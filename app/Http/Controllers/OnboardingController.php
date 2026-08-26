<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    public function reset(Request $request)
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));

        DB::transaction(function () use ($internship) {
            Storage::disk('local')->deleteDirectory("proposals/{$internship->id}");
            Storage::disk('local')->deleteDirectory("fik/{$internship->id}");
            $internship->proposal()->first()?->delete();
            $conversion = $internship->conversionProposal()->first();
            $conversion?->items()->delete();
            $conversion?->delete();
            WorkflowForm::where('internship_id', $internship->id)->delete();
            $internship->workflowEvents()->delete();
            $internship->update(['fik_flow_status' => 'ID diterima', 'fik_document_path' => null]);
        });

        return redirect()->route('student.onboarding')->with('success', 'Progress onboarding demo berhasil direset.');
    }

    public function __invoke(Request $request): Response
    {
        $internship = Internship::with(['proposal', 'conversionProposal'])->findOrFail($request->session()->get('student_internship_id'));
        $workflowEvents = $internship->workflowEvents()->latest('occurred_at')->get()->groupBy('phase')->map(fn ($events) => $events->first())->map(fn ($event) => ['status' => $event->status, 'actor' => $event->actor_name, 'note' => $event->note, 'occurred_at' => $event->occurred_at?->toISOString()]);
        $workflowFormDetails = WorkflowForm::where('internship_id', $internship->id)->get()->mapWithKeys(fn ($form) => [$form->form_key => ['status' => $form->status, 'data' => $form->data]])->all();
        $labels = ['terkirim' => 'Terkirim', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'dikirim' => 'Dikirim', 'diterima_oleh_fik' => 'Diterima oleh FIK', 'dikirim_ke_mitra' => 'Dikirim ke Mitra', 'diterima_oleh_mitra' => 'Diterima oleh Mitra', 'surat_dikirim_ke_mitra' => 'Surat dikirim ke Mitra', 'form_terkirim' => 'Form terkirim', 'pengajuan_dosen_ke_fakultas' => 'Pengajuan dosen ke fakultas', 'mahasiswa_menerima_nama_dosen' => 'Mahasiswa menerima nama dosen'];
        $fikStatuses = collect(['pengantar', 'dpl', 'terima-kasih'])->mapWithKeys(function ($phase) use ($internship, $labels) {
            $status = $internship->workflowEvents()->where('phase', $phase)->latest('id')->value('status');

            return [$phase => $labels[$status] ?? ($phase === 'dpl' ? 'Belum diajukan' : 'ID diterima')];
        });

        return Inertia::render('Mahasiswa/Onboarding', ['internship' => $internship, 'proposal' => $internship->proposal, 'conversionProposal' => $internship->conversionProposal, 'fikStatuses' => $fikStatuses, 'workflowForms' => collect($workflowFormDetails)->mapWithKeys(fn ($form, $key) => [$key => $form['status']]), 'workflowFormDetails' => $workflowFormDetails, 'workflowEvents' => $workflowEvents, 'proposalStatus' => $internship->proposal?->status ?? 'draft']);
    }
}
