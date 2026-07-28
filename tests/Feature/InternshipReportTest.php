<?php

namespace Tests\Feature;

use App\Models\ConversionProposal;
use App\Models\Course;
use App\Models\CourseOutcome;
use App\Models\Internship;
use App\Models\Proposal;
use App\Models\WorkflowForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class InternshipReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_reuses_existing_data_and_downloads_word_document(): void
    {
        $course = Course::create(['code' => 'IF001', 'name' => 'Project', 'credits' => 3]);
        $outcome = CourseOutcome::create(['course_id' => $course->id, 'position' => 1, 'description' => 'Build']);
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'S1 Informatika', 'internship_type' => 'Magang Mandiri', 'company_name' => 'PT', 'company_address' => 'Jalan', 'pic_name' => 'PIC', 'pic_title' => 'Manager', 'fik_status' => 'approved', 'dpl_name' => 'DPL', 'start_date' => '2026-07-01', 'end_date' => '2026-08-31']);
        Storage::disk('local')->put('proposals/1/proposal.doc', 'proposal approved');
        $proposal = Proposal::create(['internship_id' => $internship->id, 'status' => 'approved', 'document_path' => 'proposals/1/proposal.doc', 'document_name' => 'proposal.doc', 'pic_email' => 'pic@test.test', 'pic_phone' => '081', 'student_phone' => '082', 'conversion_rows' => []]);
        $conversion = ConversionProposal::create(['internship_id' => $internship->id, 'status' => 'approved']);
        $conversion->items()->create(['course_id' => $course->id, 'outcome_ids' => [$outcome->id], 'activity' => 'Membangun API', 'objective' => 'Sesuai CPMK', 'hours' => 135]);
        WorkflowForm::create(['internship_id' => $internship->id, 'form_key' => 'logbook', 'status' => 'draft', 'data' => ['entries' => [['tanggal' => '2026-07-01', 'kegiatan' => 'Coding', 'hasil' => 'API']]]]);
        WorkflowForm::create(['internship_id' => $internship->id, 'form_key' => 'penilaian-mitra', 'status' => 'completed', 'data' => ['items' => [['course' => 'IF001 · Project', 'outcomes' => [['label' => 'CPMK 1: Build', 'score' => 90]]]]]]);
        $payload = ['attendance_evidence' => 'https://example.test/presensi', 'photos' => [UploadedFile::fake()->image('foto-1.jpg'), UploadedFile::fake()->image('foto-2.png')], 'certificate' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'), 'summary' => 'Ringkasan kerja', 'conclusion' => 'Kesimpulan kerja', 'action' => 'preview'];

        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/laporan', $payload)->assertRedirect('/mahasiswa/laporan/preview');
        $report = WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'laporan-magang'])->firstOrFail();
        $this->assertCount(2, $report->data['photo_paths']);
        $this->assertNotEmpty($report->data['certificate_path']);
        $preview = $this->withSession(['student_internship_id' => $internship->id])->get('/mahasiswa/laporan/preview')->assertOk()->assertSee(['MHS', 'PIC', 'DPL', 'IF001', 'CPMK 1', 'Membangun API', '90', 'Ringkasan kerja', 'tanpa login', 'Foto 1', 'Foto 2', 'Buka sertifikat', 'Cetak / Simpan PDF', 'Download DOC', 'event.stopPropagation()']);
        preg_match('/href="([^"]*public\/proposal[^"]*)"/', $preview->getContent(), $matches);
        $this->get(html_entity_decode($matches[1]))->assertOk()->assertDownload('proposal.doc');
        $this->get("/public/proposal/{$proposal->id}?signature=invalid")->assertForbidden();
        preg_match('/href="([^"]*public\/laporan[^"]*photo[^"]*)"/', $preview->getContent(), $evidence);
        $this->get(html_entity_decode($evidence[1]))->assertOk();
        $this->withSession(['student_internship_id' => $internship->id])->get('/mahasiswa/laporan/download')->assertOk()->assertHeader('content-type', 'application/msword; charset=UTF-8')->assertDownload('Laporan-Magang-31.1.doc');
    }
}
