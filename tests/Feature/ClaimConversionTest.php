<?php

namespace Tests\Feature;

use App\Mail\ConversionClaimSubmitted;
use App\Models\ConversionProposal;
use App\Models\Course;
use App\Models\CourseOutcome;
use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ClaimConversionTest extends TestCase
{
    use RefreshDatabase;

    public function test_claim_reuses_approved_cpmk_and_report_summary(): void
    {
        Mail::fake();
        $internship = Internship::create(['id_magang'=>'FIK1','nim'=>'31.1','student_name'=>'MHS','student_email'=>'mhs@test.test','study_program'=>'S1 Informatika','internship_type'=>'Magang Mandiri','company_name'=>'PT','company_address'=>'Jalan','pic_name'=>'PIC','pic_title'=>'Manager','fik_status'=>'approved','dpl_email'=>'dpl@test.test']);
        $course = Course::create(['code'=>'IF001','name'=>'Project','credits'=>3]);
        $outcome = CourseOutcome::create(['course_id'=>$course->id,'position'=>1,'description'=>'Membangun layanan API']);
        $conversion = ConversionProposal::create(['internship_id'=>$internship->id,'status'=>'approved']);
        $conversion->items()->create(['course_id'=>$course->id,'outcome_ids'=>[$outcome->id],'activity'=>'Aktivitas lama','objective'=>'Tujuan','hours'=>135]);
        Storage::disk('local')->put('reports/1/photos/foto.jpg','foto');
        Storage::disk('local')->put('reports/1/certificate/sertifikat.pdf','sertifikat');
        WorkflowForm::create(['internship_id'=>$internship->id,'form_key'=>'laporan-magang','status'=>'draft','data'=>['attendance_evidence'=>'https://example.test/presensi','summary'=>'Implementasi dan pengujian API produksi.','conclusion'=>'API siap produksi.','photo_paths'=>['reports/1/photos/foto.jpg'],'certificate_path'=>'reports/1/certificate/sertifikat.pdf']]);
        WorkflowForm::create(['internship_id'=>$internship->id,'form_key'=>'logbook','status'=>'draft','data'=>['entries'=>[['tanggal'=>'2026-07-01','kegiatan'=>'Menguji API','hasil'=>'Semua pengujian lulus']]]]);
        WorkflowForm::create(['internship_id'=>$internship->id,'form_key'=>'dokumen-klaim','status'=>'submitted','data'=>['documents'=>'lengkap']]);

        $this->withSession(['student_internship_id'=>$internship->id])->get('/mahasiswa/form/klaim-nilai')->assertOk()->assertSee(['CPMK 1: Membangun layanan API','IF001','Implementasi dan pengujian API produksi.']);
        $this->withSession(['student_internship_id'=>$internship->id])->post('/mahasiswa/form/klaim-nilai', ['data'=>['items'=>[['cpmk'=>'PALSU']]]])->assertRedirect('/mahasiswa/form/klaim-nilai');

        $claim = WorkflowForm::where(['internship_id'=>$internship->id,'form_key'=>'klaim-nilai'])->firstOrFail();
        $this->assertSame('submitted', $claim->status);
        $this->assertSame('CPMK 1: Membangun layanan API', $claim->data['items'][0]['cpmk']);
        $this->assertSame('Implementasi dan pengujian API produksi.', $claim->data['items'][0]['evidence']);
        Mail::assertSent(ConversionClaimSubmitted::class, function ($mail) { $html=$mail->render(); return $mail->hasTo('dpl@test.test') && collect(['Implementasi dan pengujian API produksi.','Buka bukti presensi','Foto dokumentasi 1','Buka sertifikat','Menguji API','Beri Nilai'])->every(fn($text)=>str_contains($html,$text)); });

        $reviewUrl=URL::temporarySignedRoute('dpl.claim.review.form',now()->addMinutes(15),['workflowForm'=>$claim,'decision'=>'approved']);
        $this->get($reviewUrl)->assertOk()->assertSee(['Nilai DPL (0–100)','Kirim Penilaian dan Setujui']);
        $submitUrl=URL::temporarySignedRoute('dpl.claim.review',now()->addMinutes(15),['workflowForm'=>$claim,'decision'=>'approved']);
        $this->post($submitUrl,['scores'=>[$outcome->id=>88.5],'note'=>'Baik'])->assertOk()->assertSee('Keputusan tersimpan');
        $this->assertDatabaseHas('workflow_forms',['id'=>$claim->id,'status'=>'approved']);
        $this->assertSame(88.5,$claim->fresh()->data['items'][0]['score']);
        $this->post($submitUrl)->assertConflict();
    }
}
