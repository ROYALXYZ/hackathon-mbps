<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Inertia\Inertia;

class InternshipReportController extends Controller
{
    public function edit(Request $request)
    {
        $internship = $this->internship($request);

        return inertia('Mahasiswa/Laporan/Form', ['internship' => $internship, 'report' => $this->report($internship), 'reused' => $this->reused($internship)]);
    }

    public function store(Request $request)
    {
        $internship = $this->internship($request);
        $existing = $this->report($internship)?->data ?? [];
        $data = $request->validate(['attendance_evidence' => ['required', 'url', 'max:2000'], 'photos' => [empty($existing['photo_paths']) ? 'required' : 'nullable', 'array', 'max:10'], 'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'], 'certificate' => [empty($existing['certificate_path']) ? 'required' : 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:10240'], 'summary' => ['required', 'string', 'max:5000'], 'conclusion' => ['required', 'string', 'max:5000'], 'action' => ['required', 'in:draft,preview']]);
        $action = $data['action'];
        unset($data['action']);
        $photos = $data['photos'] ?? [];
        unset($data['photos']);
        $certificate = $data['certificate'] ?? null;
        unset($data['certificate']);
        $data['photo_paths'] = $existing['photo_paths'] ?? [];
        foreach ($photos as $photo) {
            $data['photo_paths'][] = $photo->store("reports/{$internship->id}/photos", 'local');
        }
        $data['certificate_path'] = $existing['certificate_path'] ?? null;
        if ($certificate) {
            if ($data['certificate_path']) {
                Storage::disk('local')->delete($data['certificate_path']);
            }
            $data['certificate_path'] = $certificate->store("reports/{$internship->id}/certificate", 'local');
        }
        WorkflowForm::updateOrCreate(['internship_id' => $internship->id, 'form_key' => 'laporan-magang'], ['data' => $data, 'status' => 'draft']);

        return $action === 'preview'
            ? Inertia::location(route('student.report.preview'))
            : back()->with('success', 'Draft laporan tersimpan.');
    }

    public function preview(Request $request)
    {
        $internship = $this->internship($request);
        abort_unless($this->report($internship), 404, 'Laporan belum disimpan.');
        $report = $this->report($internship);

        return view('internship-report', ['internship' => $internship, 'report' => $report, 'reused' => $this->reused($internship), 'proposalUrl' => $this->proposalUrl($internship), 'evidenceUrls' => $this->evidenceUrls($report)]);
    }

    public function download(Request $request)
    {
        $internship = $this->internship($request);
        $report = $this->report($internship);
        abort_unless($report, 404, 'Laporan belum disimpan.');
        $html = view('internship-report', ['internship' => $internship, 'report' => $report, 'reused' => $this->reused($internship), 'proposalUrl' => $this->proposalUrl($internship), 'evidenceUrls' => $this->evidenceUrls($report), 'download' => true])->render();

        return response($html, 200, ['Content-Type' => 'application/msword; charset=UTF-8', 'Content-Disposition' => 'attachment; filename="Laporan-Magang-'.$internship->nim.'.doc"']);
    }

    private function internship(Request $request): Internship
    {
        return Internship::with(['proposal', 'conversionProposal.items.course.outcomes'])->findOrFail($request->session()->get('student_internship_id'));
    }

    private function report(Internship $internship): ?WorkflowForm
    {
        return WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'laporan-magang'])->first();
    }

    private function proposalUrl(Internship $internship): ?string
    {
        return $internship->proposal?->status === 'approved' && $internship->proposal->document_path
            ? URL::temporarySignedRoute('public.proposal.download', now()->addDays(30), ['proposal' => $internship->proposal])
            : null;
    }

    private function evidenceUrls(WorkflowForm $report): array
    {
        return ['photos' => collect($report->data['photo_paths'] ?? [])->keys()->map(fn ($index) => URL::temporarySignedRoute('public.report-evidence', now()->addDays(30), ['workflowForm' => $report, 'type' => 'photo', 'index' => $index]))->all(), 'certificate' => ! empty($report->data['certificate_path']) ? URL::temporarySignedRoute('public.report-evidence', now()->addDays(30), ['workflowForm' => $report, 'type' => 'certificate', 'index' => 0]) : null];
    }

    private function reused(Internship $internship): array
    {
        return ['logbook' => WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'logbook'])->first()?->data['entries'] ?? [], 'partnerAssessment' => WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'penilaian-mitra'])->first()?->data, 'conversionItems' => $internship->conversionProposal?->items ?? []];
    }
}
