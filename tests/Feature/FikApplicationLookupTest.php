<?php

namespace Tests\Feature;

use App\Mail\DplAssigned;
use App\Models\Internship;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class FikApplicationLookupTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_resend_dpl_assignment_email_to_the_assigned_dpl(): void
    {
        Mail::fake();
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'dpl_name' => 'DPL Test', 'dpl_email' => 'dpl@test.test']);

        $this->withSession(['student_internship_id' => $internship->id])
            ->post('/mahasiswa/fik/dpl/resend')
            ->assertRedirect('/mahasiswa/onboarding')
            ->assertSessionHas('success');

        Mail::assertSent(DplAssigned::class, fn ($mail) => $mail->hasTo('dpl@test.test'));
    }

    public function test_thank_you_letter_moves_from_sent_to_received_by_fik(): void
    {
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved']);

        $this->withSession(['student_internship_id' => $internship->id])
            ->post('/mahasiswa/fik/terima-kasih')
            ->assertRedirect('/mahasiswa/onboarding');

        $this->assertDatabaseHas('workflow_events', ['internship_id' => $internship->id, 'phase' => 'terima-kasih', 'status' => 'dikirim']);

        foreach (['diterima_oleh_fik', 'dikirim_ke_mitra', 'diterima_oleh_mitra'] as $status) {
            $this->withSession(['student_internship_id' => $internship->id])
                ->post('/mahasiswa/fik/terima-kasih')
                ->assertRedirect('/mahasiswa/onboarding');

            $this->assertDatabaseHas('workflow_events', ['internship_id' => $internship->id, 'phase' => 'terima-kasih', 'status' => $status]);
        }
    }

    public function test_lookup_returns_the_read_only_fik_application(): void
    {
        Internship::create([
            'id_magang' => 'FIK0000011', 'nim' => '31.11.0001', 'student_name' => 'MHS 1',
            'student_email' => 'mhs@students.amikom.ac.id', 'study_program' => 'S1 Informatika',
            'company_name' => 'PT Contoh', 'fik_status' => 'approved',
        ]);

        $this->getJson('/api/v1/fik/applications/31.11.0001')
            ->assertOk()
            ->assertJsonPath('data.id_magang', 'FIK0000011')
            ->assertJsonPath('data.status', 'approved');
    }

    public function test_lookup_returns_not_found_for_unknown_nim(): void
    {
        $this->getJson('/api/v1/fik/applications/99.99.9999')
            ->assertNotFound()
            ->assertJsonPath('message', 'Pengajuan FIK tidak ditemukan.');
    }
}
