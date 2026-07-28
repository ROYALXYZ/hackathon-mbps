<?php

namespace App\Http\Controllers;

use App\Mail\DplAssigned;
use App\Models\Internship;
use App\Models\WorkflowEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class FikFlowController extends Controller
{
    private const FORM_URL = 'https://docs.google.com/forms/d/e/1FAIpQLSdYrZkBFmIvKtDYpFpfJOrDUziBsuzo3TAG5bgoJk-oiGRugQ/viewform';

    public function openForm(Request $request, string $kind)
    {
        $flows = [
            'pengantar' => ['Terkirim', 'Diproses', 'Diterima', 'Surat dikirim ke Mitra'],
            'dpl' => ['Form terkirim', 'Pengajuan dosen ke fakultas', 'Mahasiswa menerima nama dosen'],
            'terima-kasih' => ['Dikirim', 'Diterima oleh FIK', 'Dikirim ke Mitra', 'Diterima oleh Mitra'],
        ];
        abort_unless(isset($flows[$kind]), 404);
        DB::transaction(function () use ($request, $kind, $flows) {
            $internship = Internship::lockForUpdate()->findOrFail($request->session()->get('student_internship_id'));
            $statuses = $flows[$kind];
            $terminal = end($statuses);
            $terminalKey = strtolower(str_replace(' ', '_', $terminal));
            $alreadyDone = WorkflowEvent::where(['internship_id' => $internship->id, 'phase' => $kind, 'status' => $terminalKey])->exists();
            if ($alreadyDone) return;

            $path = "fik/{$internship->id}/{$kind}.pdf";
            Storage::disk('local')->put($path, "%PDF-1.4\n%%EOF");
            foreach ($statuses as $status) {
                WorkflowEvent::create(['internship_id' => $internship->id, 'phase' => $kind, 'status' => strtolower(str_replace(' ', '_', $status)), 'actor_type' => 'fik', 'actor_name' => 'FIK (dummy)', 'note' => 'Form FIK selesai · '.$status, 'occurred_at' => now()]);
            }
            $internship->update(['fik_flow_status' => $terminal, 'fik_document_path' => $path]);
        });

        return redirect()->away(self::FORM_URL);
    }

    public function start(Request $request, string $kind)
    {
        $internshipId = $request->session()->get('student_internship_id');
        $labels = ['pengantar' => 'Surat Pengantar FIK', 'dpl' => 'Pengajuan Dospem FIK', 'terima-kasih' => 'Surat Ucapan Terima Kasih FIK'];
        abort_unless(isset($labels[$kind]), 404);
        $result = DB::transaction(function () use ($internshipId, $kind, $labels) {
            $internship = Internship::lockForUpdate()->findOrFail($internshipId);
            $statuses = ['terkirim' => 'Terkirim', 'diproses' => 'Diproses', 'diterima' => 'Diterima', 'dikirim' => 'Dikirim', 'diterima_oleh_fik' => 'Diterima oleh FIK', 'dikirim_ke_mitra' => 'Dikirim ke Mitra', 'diterima_oleh_mitra' => 'Diterima oleh Mitra', 'surat_dikirim_ke_mitra' => 'Surat dikirim ke Mitra', 'form_terkirim' => 'Form terkirim', 'pengajuan_dosen_ke_fakultas' => 'Pengajuan dosen ke fakultas', 'mahasiswa_menerima_nama_dosen' => 'Mahasiswa menerima nama dosen'];
            $lastStatus = WorkflowEvent::where(['internship_id' => $internship->id, 'phase' => $kind])->latest('id')->value('status');
            $next = $kind === 'terima-kasih'
                ? ['ID diterima' => 'Dikirim', 'Dikirim' => 'Diterima oleh FIK', 'Diterima oleh FIK' => 'Dikirim ke Mitra', 'Dikirim ke Mitra' => 'Diterima oleh Mitra']
                : ($kind === 'dpl'
                ? ['Belum diajukan' => 'Form terkirim', 'Form terkirim' => 'Pengajuan dosen ke fakultas', 'Pengajuan dosen ke fakultas' => 'Mahasiswa menerima nama dosen']
                : ['ID diterima' => 'Terkirim', 'Terkirim' => 'Diproses', 'Diproses' => 'Diterima', 'Diterima' => 'Surat dikirim ke Mitra']);
            $current = $statuses[$lastStatus] ?? ($kind === 'dpl' ? 'Belum diajukan' : 'ID diterima');
            abort_if(! isset($next[$current]), 409, 'Proses FIK ini sudah selesai.');
            $status = $next[$current];
            $path = "fik/{$internship->id}/{$kind}.pdf";
            $pdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count 0>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF";
            Storage::disk('local')->put($path, $pdf);
            $internship->update(['fik_flow_status' => $status, 'fik_document_path' => $path]);
            WorkflowEvent::create(['internship_id' => $internship->id, 'phase' => $kind, 'status' => strtolower(str_replace(' ', '_', $status)), 'actor_type' => 'fik', 'actor_name' => 'FIK (dummy)', 'note' => $labels[$kind].' - '.$internship->student_name.' · '.$status, 'occurred_at' => now()]);

            return $status;
        });

        return redirect()->route('student.onboarding')->with('success', 'Simulasi FIK · '.$result);
    }

    public function document(Request $request)
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));
        abort_unless($internship->fik_document_path && Storage::disk('local')->exists($internship->fik_document_path), 404);

        return Storage::disk('local')->download($internship->fik_document_path, 'dokumen-fik.pdf');
    }

    public function resendDpl(Request $request)
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));
        abort_unless($internship->dpl_email, 422, 'Email DPL belum tersedia.');
        abort_unless($internship->dpl_name, 422, 'DPL belum ditetapkan.');

        Mail::to($internship->dpl_email)->send(new DplAssigned($internship));

        return redirect()->route('student.onboarding')->with('success', 'Email penetapan DPL dikirim ulang ke '.$internship->dpl_email.'.');
    }
}
