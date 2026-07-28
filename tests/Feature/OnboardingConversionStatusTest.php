<?php

namespace Tests\Feature;

use App\Models\ConversionProposal;
use App\Models\Internship;
use App\Models\Proposal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingConversionStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_onboarding_exposes_dpl_conversion_decision(): void
    {
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved']);
        Proposal::create(['internship_id' => $internship->id, 'status' => 'approved', 'conversion_rows' => []]);
        ConversionProposal::create(['internship_id' => $internship->id, 'status' => 'revision', 'review_note' => 'Perjelas pemetaan CPMK.']);

        $this->withSession(['student_internship_id' => $internship->id])
            ->get('/mahasiswa/onboarding')
            ->assertOk()
            ->assertInertia(fn ($page) => $page
                ->where('conversionProposal.status', 'revision')
                ->where('conversionProposal.review_note', 'Perjelas pemetaan CPMK.'));
    }

    public function test_student_can_open_but_cannot_change_conversion_form_after_submission_or_approval(): void
    {
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved']);
        Proposal::create(['internship_id' => $internship->id, 'status' => 'approved', 'conversion_rows' => []]);

        foreach (['submitted', 'approved'] as $status) {
            ConversionProposal::updateOrCreate(['internship_id' => $internship->id], ['status' => $status]);
            $this->withSession(['student_internship_id' => $internship->id])
                ->get('/mahasiswa/konversi')
                ->assertOk()
                ->assertInertia(fn ($page) => $page->where('proposal.status', $status));
        }
    }

    public function test_conversion_menu_returns_student_to_onboarding_until_proposal_is_approved(): void
    {
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved']);

        $this->withSession(['student_internship_id' => $internship->id])
            ->get('/mahasiswa/konversi')
            ->assertRedirect('/mahasiswa/onboarding')
            ->assertSessionHas('error', 'Usulan Konversi tersedia setelah proposal disetujui Prodi.');
    }
}
