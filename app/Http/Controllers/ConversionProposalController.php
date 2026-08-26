<?php

namespace App\Http\Controllers;

use App\Mail\ConversionProposalSubmitted;
use App\Models\ConversionProposal;
use App\Models\Course;
use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class ConversionProposalController extends Controller
{
    public function edit(Request $request)
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));
        if ($internship->proposal?->status !== 'approved') {
            return redirect()->route('student.onboarding')->with('error', 'Usulan Konversi tersedia setelah proposal disetujui Prodi.');
        }

        return inertia('Mahasiswa/Konversi/Form', [
            'internship' => $internship,
            'courses' => Course::with('outcomes')->orderBy('code')->get(),
            'proposal' => $internship->conversionProposal()->with('items.course.outcomes')->first(),
            'approvedProposal' => $internship->proposal,
        ]);
    }

    public function store(Request $request)
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));
        abort_unless($internship->proposal?->status === 'approved', 403, 'Proposal harus disetujui Prodi terlebih dahulu.');
        abort_if(in_array($internship->conversionProposal?->status, ['submitted', 'approved'], true), 409, 'Usulan konversi sudah dikirim dan tidak dapat diubah.');
        $data = $request->validate([
            'action' => ['required', 'in:draft,submit'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.course_id' => ['required', 'integer', 'exists:courses,id', 'distinct'],
            'items.*.outcome_ids' => ['required', 'array', 'min:1'],
            'items.*.outcome_ids.*' => ['integer', 'exists:course_outcomes,id'],
            'items.*.activity' => ['required', 'string', 'max:1000'],
            'items.*.objective' => ['required', 'string', 'max:2000'],
            'items.*.hours' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);
        $approvedRows = collect($internship->proposal->conversion_rows ?? []);
        if ($approvedRows->count() !== count($data['items'])) {
            return back()->withErrors(['items' => 'Mata kuliah harus mengikuti proposal yang sudah disetujui.'])->withInput();
        }
        foreach ($data['items'] as $index => $item) {
            $approved = $approvedRows[$index] ?? [];
            $sameOutcomes = collect($item['outcome_ids'])->map(fn ($id) => (int) $id)->sort()->values()->all() === collect($approved['outcome_ids'] ?? [])->map(fn ($id) => (int) $id)->sort()->values()->all();
            if ((int) $item['course_id'] !== (int) ($approved['course_id'] ?? 0) || ! $sameOutcomes || (int) $item['hours'] !== (int) ($approved['hours'] ?? 0)) {
                return back()->withErrors(["items.$index" => 'MK, CPMK, dan jam mengikuti proposal yang telah disetujui.'])->withInput();
            }
        }
        $credits = Course::whereIn('id', collect($data['items'])->pluck('course_id'))->sum('credits');
        if ($credits > 20) {
            return back()->withErrors(['items' => 'Total konversi maksimal 20 SKS.'])->withInput();
        }
        foreach ($data['items'] as $index => $item) {
            $ids = collect($item['outcome_ids'])->map(fn ($id) => (int) $id)->unique()->values();
            if (Course::find($item['course_id'])->outcomes()->whereIn('id', $ids)->count() !== $ids->count()) {
                return back()->withErrors(["items.$index.outcome_ids" => 'CPMK harus berasal dari mata kuliah yang dipilih.'])->withInput();
            } $data['items'][$index]['outcome_ids'] = $ids->all();
        }
        DB::transaction(function () use ($internship, $data) {
            $proposal = ConversionProposal::updateOrCreate(['internship_id' => $internship->id], ['status' => $data['action'] === 'submit' ? 'submitted' : 'draft']);
            $proposal->items()->delete();
            $proposal->items()->createMany($data['items']);
        });
        if ($data['action'] === 'submit') {
            abort_unless($internship->dpl_email, 422, 'Email DPL belum tersedia.');
            try {
                Mail::to($internship->dpl_email)->send(new ConversionProposalSubmitted($internship));
            } catch (\Throwable $e) {
                report($e);

                return back()->with('error', 'Usulan tersimpan, tetapi email gagal dikirim. Pastikan Mailpit aktif.');
            }
        }

        return redirect()->route('student.conversion.edit')->with('success', 'Usulan konversi disimpan.');
    }

    public function resend(Request $request)
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));
        abort_unless($internship->proposal?->status === 'approved', 403, 'Proposal harus disetujui Prodi terlebih dahulu.');
        abort_unless($internship->conversionProposal?->status === 'submitted', 422, 'Usulan konversi belum diajukan.');
        abort_unless($internship->dpl_email, 422, 'Email DPL belum tersedia.');

        try {
            Mail::to($internship->dpl_email)->send(new ConversionProposalSubmitted($internship));
        } catch (\Throwable $e) {
            report($e);

            return back()->with('error', 'Email gagal dikirim. Pastikan Mailpit aktif.');
        }

        return back()->with('success', 'Email usulan konversi dikirim ulang ke DPL.');
    }

    public function reviewForm(Request $request, ConversionProposal $conversionProposal, string $decision)
    {
        abort_unless(in_array($decision, ['approved', 'revision', 'rejected'], true), 404);
        abort_unless($request->hasValidSignature(), 403, 'Link review tidak valid atau sudah kedaluwarsa.');
        abort_unless($conversionProposal->status === 'submitted', 409, 'Usulan sudah direview.');

        return view('conversion-proposal-review', compact('conversionProposal', 'decision'));
    }

    public function review(Request $request, ConversionProposal $conversionProposal, string $decision)
    {
        abort_unless(in_array($decision, ['approved', 'revision', 'rejected'], true), 404);
        abort_unless($request->hasValidSignature(), 403, 'Link review tidak valid atau sudah kedaluwarsa.');
        abort_unless($conversionProposal->status === 'submitted', 409, 'Usulan sudah direview.');
        $data = $request->validate(['note' => [in_array($decision, ['revision', 'rejected'], true) ? 'required' : 'nullable', 'string', 'max:2000']]);

        $conversionProposal->update(['status' => $decision, 'review_note' => $data['note'] ?? null]);

        return view('conversion-proposal-review-result', ['conversionProposal' => $conversionProposal->load('internship'), 'decision' => $decision]);
    }
}
