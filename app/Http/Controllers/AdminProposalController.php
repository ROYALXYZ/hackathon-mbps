<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\WorkflowEvent;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class AdminProposalController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('AdminProdi/Proposal/Antrean', [
            'proposals' => Proposal::with('internship')->whereIn('status', ['submitted', 'revision'])->latest('submitted_at')->get(),
        ]);
    }

    public function show(Proposal $proposal): Response
    {
        return Inertia::render('AdminProdi/Proposal/Review', ['proposal' => $proposal->load('internship')]);
    }

    public function review(Request $request, Proposal $proposal): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'in:approved,revision,rejected'],
            'review_note' => [Rule::requiredIf(in_array($request->input('decision'), ['revision', 'rejected'], true)), 'nullable', 'string', 'max:2000'],
        ]);

        abort_unless(in_array($proposal->status, ['submitted', 'revision'], true), 409, 'Proposal tidak dapat direview lagi.');
        DB::transaction(function () use ($proposal, $data, $request) { $proposal->update(['status' => $data['decision'], 'review_note' => $data['review_note'] ?? null]); WorkflowEvent::create([
            'internship_id' => $proposal->internship_id,
            'phase' => 'pengajuan_proposal',
            'status' => $data['decision'],
            'actor_type' => 'admin_prodi',
            'actor_name' => $request->user()->name,
            'note' => match ($data['decision']) {
                'approved' => 'Proposal disetujui Prodi.',
                'revision' => 'Proposal membutuhkan revisi Prodi.',
                default => 'Proposal ditolak Prodi.',
            },
            'occurred_at' => now(),
        ]); });

        return redirect()->route('admin.proposals.index');
    }

    public function download(Proposal $proposal)
    {
        abort_unless($proposal->document_path && Storage::disk('local')->exists($proposal->document_path), 404);
        return Storage::disk('local')->download($proposal->document_path, $proposal->document_name);
    }

    public function downloadCv(Proposal $proposal)
    {
        abort_unless($proposal->cv_path && Storage::disk('local')->exists($proposal->cv_path), 404);
        return Storage::disk('local')->download($proposal->cv_path);
    }
}
