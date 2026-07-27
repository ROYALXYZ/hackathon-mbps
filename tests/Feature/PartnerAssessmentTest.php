<?php

namespace Tests\Feature;

use App\Mail\PartnerAssessmentRequested;
use App\Models\ConversionProposal;
use App\Models\Course;
use App\Models\CourseOutcome;
use App\Models\Internship;
use App\Models\Proposal;
use App\Models\WorkflowForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PartnerAssessmentTest extends TestCase
{
    use RefreshDatabase;

    private function setupAssessment(): array
    {
        $course = Course::create(['code' => 'IF001', 'name' => 'Project', 'credits' => 3]);
        $outcome = CourseOutcome::create(['course_id' => $course->id, 'position' => 1, 'description' => 'Build']);
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'pic_name' => 'PIC', 'fik_status' => 'approved']);
        Proposal::create(['internship_id' => $internship->id, 'status' => 'approved', 'pic_email' => 'pic@partner.test', 'conversion_rows' => []]);
        $proposal = ConversionProposal::create(['internship_id' => $internship->id, 'status' => 'approved']);
        $proposal->items()->create(['course_id' => $course->id, 'outcome_ids' => [$outcome->id], 'activity' => 'Build', 'objective' => 'Learn', 'hours' => 135]);
        return [$internship, $outcome];
    }

    public function test_student_request_sends_reused_course_and_outcome_to_pic(): void
    {
        Mail::fake();
        [$internship] = $this->setupAssessment();

        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/penilaian-mitra/request')->assertRedirect()->assertSessionHas('success');

        $form = WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'penilaian-mitra'])->firstOrFail();
        $this->assertSame('requested', $form->status);
        $this->assertSame('IF001 · Project', $form->data['items'][0]['course']);
        $this->assertSame('CPMK 1: Build', $form->data['items'][0]['outcomes'][0]['label']);
        Mail::assertSent(PartnerAssessmentRequested::class, fn ($mail) => $mail->hasTo('pic@partner.test'));
    }

    public function test_pic_submits_numeric_scores_once_through_signed_link(): void
    {
        Mail::fake();
        [$internship, $outcome] = $this->setupAssessment();
        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/penilaian-mitra/request');
        $form = WorkflowForm::where('internship_id', $internship->id)->where('form_key', 'penilaian-mitra')->firstOrFail();
        $url = URL::temporarySignedRoute('partner.assessment.store', now()->addMinutes(30), ['workflowForm' => $form]);

        $this->post($url, ['scores' => [$outcome->id => 87.5], 'note' => 'Baik'])->assertOk();
        $form->refresh();
        $this->assertSame('completed', $form->status);
        $this->assertSame(87.5, $form->data['items'][0]['outcomes'][0]['score']);
        $this->post($url, ['scores' => [$outcome->id => 90]])->assertConflict();
        $this->withSession(['student_internship_id' => $internship->id])->post('/mahasiswa/penilaian-mitra/request')->assertConflict();
        $this->post("/mitra/penilaian/{$form->id}?signature=invalid")->assertForbidden();
    }
}
