<?php

namespace Tests\Feature;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogbookTest extends TestCase
{
    use RefreshDatabase;

    private function internship(): Internship
    {
        return Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'dpl_name' => 'DPL', 'start_date' => '2026-07-01', 'end_date' => '2026-08-31']);
    }

    public function test_logbook_persists_and_can_be_updated(): void
    {
        $internship = $this->internship();
        $entry = ['tanggal' => '2026-07-05', 'kategori' => 'Development', 'kegiatan' => 'Membuat API', 'hasil' => 'Endpoint selesai'];

        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/form/logbook', ['action' => 'draft', 'data' => ['entries' => [$entry]]])->assertRedirect()->assertSessionHas('success', 'Form tersimpan.');
        $this->assertDatabaseHas('workflow_forms', ['internship_id' => $internship->id, 'form_key' => 'logbook', 'status' => 'draft']);
        $this->withSession(['student_internship_id' => $internship->id])->get('/mahasiswa/form/logbook')->assertInertia(fn ($page) => $page->where('form.data.entries.0.kegiatan', 'Membuat API')->where('internship.student_email', 'mhs@test.test')->where('internship.dpl_name', 'DPL'));

        $entry['hasil'] = 'Endpoint diuji';
        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/form/logbook', ['action' => 'draft', 'data' => ['entries' => [$entry]]])->assertRedirect();
        $this->assertSame('Endpoint diuji', WorkflowForm::where('internship_id', $internship->id)->first()->data['entries'][0]['hasil']);
    }

    public function test_logbook_allows_more_than_three_entries_per_month_but_rejects_dates_outside_period(): void
    {
        $internship = $this->internship();
        $entries = collect(range(1, 4))->map(fn ($day) => ['tanggal' => "2026-07-0{$day}", 'kategori' => 'Dev', 'kegiatan' => 'Kerja', 'hasil' => 'Selesai'])->all();

        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/form/logbook', ['action' => 'draft', 'data' => ['entries' => $entries]])->assertRedirect();
        $this->assertCount(4, WorkflowForm::where('internship_id', $internship->id)->first()->data['entries']);
        $entries[0]['tanggal'] = '2026-06-30';
        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/form/logbook', ['action' => 'draft', 'data' => ['entries' => [$entries[0]]]])->assertSessionHasErrors('data.entries.0.tanggal');
    }
}
