<?php

namespace Tests\Feature;

use App\Models\Internship;
use App\Models\Proposal;
use App\Models\WorkflowEvent;
use App\Models\WorkflowForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class OnboardingResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_reset_demo_progress_without_losing_master_data(): void
    {
        Storage::fake('local');
        $internship = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'mhs@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved', 'fik_flow_status' => 'Surat dikirim ke Mitra', 'fik_document_path' => 'fik/1/pengantar.pdf']);
        $proposal = Proposal::create(['internship_id' => $internship->id, 'status' => 'submitted']);
        WorkflowEvent::create(['internship_id' => $internship->id, 'phase' => 'pengantar', 'status' => 'surat_dikirim_ke_mitra', 'actor_type' => 'fik', 'actor_name' => 'FIK', 'note' => 'done', 'occurred_at' => Carbon::now()]);
        WorkflowForm::create(['internship_id' => $internship->id, 'form_key' => 'laporan-magang', 'status' => 'submitted', 'data' => []]);
        Storage::disk('local')->put("proposals/{$internship->id}/proposal.doc", 'proposal');
        Storage::disk('local')->put("fik/{$internship->id}/pengantar.pdf", 'fik');

        $this->withSession(['student_internship_id' => $internship->id])
            ->post('/mahasiswa/onboarding/reset')
            ->assertRedirect('/mahasiswa/onboarding')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('internships', ['id' => $internship->id, 'id_magang' => 'FIK1', 'fik_flow_status' => 'ID diterima', 'fik_document_path' => null]);
        $this->assertDatabaseMissing('proposals', ['id' => $proposal->id]);
        $this->assertDatabaseMissing('workflow_events', ['internship_id' => $internship->id]);
        $this->assertDatabaseMissing('workflow_forms', ['internship_id' => $internship->id]);
        $this->assertFalse(Storage::disk('local')->exists("proposals/{$internship->id}/proposal.doc"));
        $this->assertFalse(Storage::disk('local')->exists("fik/{$internship->id}/pengantar.pdf"));
    }
}
