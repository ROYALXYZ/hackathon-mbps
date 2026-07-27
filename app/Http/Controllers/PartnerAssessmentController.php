<?php

namespace App\Http\Controllers;

use App\Mail\PartnerAssessmentRequested;
use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class PartnerAssessmentController extends Controller
{
    public function request(Request $request)
    {
        $internship = Internship::with(['proposal', 'conversionProposal.items.course.outcomes'])->findOrFail($request->session()->get('student_internship_id'));
        abort_unless($internship->proposal?->pic_email, 422, 'Email PIC belum tersedia pada proposal.');
        abort_unless($internship->conversionProposal?->status === 'approved', 422, 'Rencana magang harus disetujui DPL terlebih dahulu.');
        abort_if(WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'penilaian-mitra', 'status' => 'completed'])->exists(), 409, 'Penilaian Mitra sudah selesai.');

        $items = $internship->conversionProposal->items->map(fn ($item) => [
            'course_id' => $item->course_id,
            'course' => $item->course->code.' · '.$item->course->name,
            'outcomes' => $item->course->outcomes->whereIn('id', $item->outcome_ids)->map(fn ($outcome) => ['id' => $outcome->id, 'label' => 'CPMK '.$outcome->position.': '.$outcome->description, 'score' => null])->values()->all(),
        ])->all();
        abort_if(empty($items), 422, 'Data MK dan CPMK belum tersedia.');

        $form = WorkflowForm::updateOrCreate(
            ['internship_id' => $internship->id, 'form_key' => 'penilaian-mitra'],
            ['data' => ['items' => $items], 'status' => 'requested'],
        );
        Mail::to($internship->proposal->pic_email)->send(new PartnerAssessmentRequested($internship, $form));

        return back()->with('success', 'Permintaan penilaian dikirim ke email PIC.');
    }

    public function form(WorkflowForm $workflowForm)
    {
        abort_unless($workflowForm->form_key === 'penilaian-mitra', 404);
        abort_if($workflowForm->status === 'completed', 409, 'Penilaian sudah dikirim.');

        return view('partner-assessment', ['form' => $workflowForm->load('internship')]);
    }

    public function store(Request $request, WorkflowForm $workflowForm)
    {
        abort_unless($workflowForm->form_key === 'penilaian-mitra', 404);
        abort_if($workflowForm->status === 'completed', 409, 'Penilaian sudah dikirim.');
        $data = $request->validate(['scores' => ['required', 'array'], 'scores.*' => ['required', 'numeric', 'min:0', 'max:100'], 'note' => ['nullable', 'string', 'max:2000']]);
        $expected = collect($workflowForm->data['items'])->flatMap(fn ($item) => collect($item['outcomes'])->pluck('id'))->map(fn ($id) => (string) $id)->sort()->values();
        abort_unless(collect(array_keys($data['scores']))->map(fn ($id) => (string) $id)->sort()->values()->all() === $expected->all(), 422, 'Data CPMK tidak sesuai.');

        $payload = $workflowForm->data;
        $payload['items'] = collect($payload['items'])->map(function ($item) use ($data) {
            $item['outcomes'] = collect($item['outcomes'])->map(function ($outcome) use ($data) { $outcome['score'] = (float) $data['scores'][$outcome['id']]; return $outcome; })->all();
            return $item;
        })->all();
        $payload['note'] = $data['note'] ?? null;
        $workflowForm->update(['data' => $payload, 'status' => 'completed']);

        return view('partner-assessment-result', ['form' => $workflowForm->load('internship')]);
    }
}
