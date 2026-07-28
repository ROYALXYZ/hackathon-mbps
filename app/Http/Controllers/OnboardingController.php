<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class OnboardingController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $internship = Internship::with(['proposal', 'conversionProposal'])->findOrFail($request->session()->get('student_internship_id'));
        $labels = ['terkirim' => 'Terkirim', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'dikirim' => 'Dikirim', 'diterima_oleh_fik' => 'Diterima oleh FIK', 'dikirim_ke_mitra' => 'Dikirim ke Mitra', 'diterima_oleh_mitra' => 'Diterima oleh Mitra', 'surat_dikirim_ke_mitra' => 'Surat dikirim ke Mitra', 'form_terkirim' => 'Form terkirim', 'pengajuan_dosen_ke_fakultas' => 'Pengajuan dosen ke fakultas', 'mahasiswa_menerima_nama_dosen' => 'Mahasiswa menerima nama dosen'];
        $fikStatuses = collect(['pengantar', 'dpl', 'terima-kasih'])->mapWithKeys(function ($phase) use ($internship, $labels) {
            $status = $internship->workflowEvents()->where('phase', $phase)->latest('id')->value('status');

            return [$phase => $labels[$status] ?? ($phase === 'dpl' ? 'Belum diajukan' : 'ID diterima')];
        });

        return Inertia::render('Onboarding', ['internship' => $internship, 'proposal' => $internship->proposal, 'conversionProposal' => $internship->conversionProposal, 'fikStatuses' => $fikStatuses, 'workflowForms' => WorkflowForm::where('internship_id', $internship->id)->pluck('status', 'form_key'), 'proposalStatus' => $internship->proposal?->status ?? 'draft']);
    }
}
