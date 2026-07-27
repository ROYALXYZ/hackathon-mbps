<?php

namespace Tests\Feature;

use App\Mail\ConversionProposalSubmitted;
use App\Models\Course;
use App\Models\CourseOutcome;
use App\Models\ConversionProposal;
use App\Models\Internship;
use App\Models\Proposal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ConversionProposalMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_submitting_conversion_proposal_sends_to_dpl(): void
    {
        Mail::fake();
        $course = Course::create(['code' => 'IF001', 'name' => 'Project', 'credits' => 3]);
        $outcome = CourseOutcome::create(['course_id' => $course->id, 'position' => 1, 'description' => 'Build']);
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'dpl_email' => 'dpl@test.test']);
        Proposal::create(['internship_id' => $internship->id, 'status' => 'approved', 'conversion_rows' => [['course_id' => $course->id, 'outcome_ids' => [$outcome->id], 'activity' => 'x', 'hours' => 135]]]);

        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/konversi', ['action' => 'submit', 'items' => [['course_id' => $course->id, 'outcome_ids' => [$outcome->id], 'activity' => 'activity', 'objective' => 'objective', 'hours' => 135]]])->assertRedirect();

        Mail::assertSent(ConversionProposalSubmitted::class, fn ($mail) => $mail->hasTo('dpl@test.test'));
    }

    public function test_submitted_conversion_proposal_can_be_resent_to_dpl(): void
    {
        Mail::fake();
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'dpl_email' => 'dpl@test.test']);
        Proposal::create(['internship_id' => $internship->id, 'status' => 'approved', 'conversion_rows' => []]);
        ConversionProposal::create(['internship_id' => $internship->id, 'status' => 'submitted']);

        $this->withSession(['student_internship_id' => $internship->id])
            ->post('/mahasiswa/konversi/resend')
            ->assertRedirect()
            ->assertSessionHas('success');

        Mail::assertSent(ConversionProposalSubmitted::class, fn ($mail) => $mail->hasTo('dpl@test.test'));
    }

    public function test_conversion_email_contains_stage_eleven_details(): void
    {
        $course = Course::create(['code' => 'IF001', 'name' => 'Project', 'credits' => 3]);
        $outcome = CourseOutcome::create(['course_id' => $course->id, 'position' => 1, 'description' => 'Build']);
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'dpl_email' => 'dpl@test.test']);
        $proposal = ConversionProposal::create(['internship_id' => $internship->id, 'status' => 'submitted']);
        $proposal->items()->create(['course_id' => $course->id, 'outcome_ids' => [$outcome->id], 'activity' => 'Membangun aplikasi', 'objective' => 'Sesuai capaian', 'hours' => 135]);

        $html = (new ConversionProposalSubmitted($internship))->render();
        foreach (['IF001', 'CPMK 1', 'Build', 'Membangun aplikasi', 'Sesuai capaian', '135 jam'] as $value) {
            $this->assertStringContainsString($value, $html);
        }
        $this->assertStringContainsString('Setujui', $html);
        $this->assertStringContainsString('Minta Revisi', $html);
        $this->assertStringContainsString('Tolak', $html);
        $this->assertStringContainsString('signature=', $html);
    }

    public function test_dpl_can_approve_from_a_signed_review_link(): void
    {
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'dpl_email' => 'dpl@test.test']);
        $proposal = ConversionProposal::create(['internship_id' => $internship->id, 'status' => 'submitted']);
        $url = URL::temporarySignedRoute('dpl.conversion.review', now()->addMinutes(15), ['conversionProposal' => $proposal, 'decision' => 'approved']);

        $this->post($url)->assertOk()->assertSee('Keputusan tersimpan');
        $this->assertDatabaseHas('conversion_proposals', ['id' => $proposal->id, 'status' => 'approved']);
        $this->post($url)->assertConflict();
    }

    public function test_revision_requires_a_note_and_invalid_signatures_are_rejected(): void
    {
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'dpl_email' => 'dpl@test.test']);
        $proposal = ConversionProposal::create(['internship_id' => $internship->id, 'status' => 'submitted']);
        $url = URL::temporarySignedRoute('dpl.conversion.review', now()->addMinutes(15), ['conversionProposal' => $proposal, 'decision' => 'revision']);

        $this->post($url)->assertSessionHasErrors('note');
        $this->post($url, ['note' => 'Perjelas pemetaan aktivitas.'])->assertOk();
        $this->assertDatabaseHas('conversion_proposals', ['id' => $proposal->id, 'status' => 'revision', 'review_note' => 'Perjelas pemetaan aktivitas.']);

        $other = ConversionProposal::create(['internship_id' => Internship::create(['id_magang' => 'FIK2', 'nim' => '31.2', 'student_name' => 'MHS 2', 'student_email' => 'mhs2@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved'])->id, 'status' => 'submitted']);
        $this->post("/dpl/konversi/{$other->id}/approved?signature=invalid")->assertForbidden();
    }
}
