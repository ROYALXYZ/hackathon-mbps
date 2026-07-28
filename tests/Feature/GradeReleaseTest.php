<?php

namespace Tests\Feature;

use App\Models\ConversionProposal;
use App\Models\Course;
use App\Models\CourseOutcome;
use App\Models\Internship;
use App\Models\User;
use App\Models\WorkflowForm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeReleaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_releases_weighted_grade_per_course(): void
    {
        $admin = User::factory()->create(['role' => 'admin_prodi']);
        $i = Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'm@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved']);
        $c = Course::create(['code' => 'IF001', 'name' => 'Project', 'credits' => 3]);
        $o1 = CourseOutcome::create(['course_id' => $c->id, 'position' => 1, 'description' => 'Build']);
        $o2 = CourseOutcome::create(['course_id' => $c->id, 'position' => 2, 'description' => 'Test']);
        $p = ConversionProposal::create(['internship_id' => $i->id, 'status' => 'approved']);
        $p->items()->create(['course_id' => $c->id, 'outcome_ids' => [$o1->id, $o2->id], 'activity' => 'API', 'objective' => 'Sesuai CPMK', 'hours' => 135]);
        WorkflowForm::create(['internship_id' => $i->id, 'form_key' => 'penilaian-mitra', 'status' => 'completed', 'data' => ['items' => [['outcomes' => [['id' => $o1->id, 'score' => 90], ['id' => $o2->id, 'score' => 80]]]]]]);
        WorkflowForm::create(['internship_id' => $i->id, 'form_key' => 'klaim-nilai', 'status' => 'approved', 'data' => ['items' => [['outcome_id' => $o1->id, 'score' => 70], ['outcome_id' => $o2->id, 'score' => 80]]]]);
        $this->actingAs($admin)->get('/admin/nilai')->assertOk()->assertInertia(fn ($page) => $page->where('students.0.grades.0.final_score', 82)->where('students.0.grades.0.letter', 'A'));
        $this->actingAs($admin)->post("/admin/nilai/{$i->id}/rilis")->assertRedirect();
        $release = WorkflowForm::where(['internship_id' => $i->id, 'form_key' => 'rilis-nilai'])->firstOrFail();
        $this->assertEquals(82, $release->data['grades'][0]['final_score']);
        $this->assertSame('A', $release->data['grades'][0]['letter']);
        $this->withSession(['student_internship_id' => $i->id])->get('/mahasiswa/dashboard')->assertInertia(fn ($page) => $page->where('release.status', 'released')->where('release.data.grades.0.final_score', 82)->where('release.data.grades.0.letter', 'A'));
        $this->assertDatabaseHas('workflow_events', ['internship_id' => $i->id, 'phase' => 'rilis-nilai', 'status' => 'released']);
        $this->actingAs($admin)->get("/admin/nilai/{$i->id}/export")
            ->assertOk()
            ->assertSee('Nilai Konversi Magang')
            ->assertSee('Simpan sebagai PDF')
            ->assertSee('IF001')
            ->assertSee('82');
    }

    public function test_grade_export_requires_admin_prodi_and_released_grade(): void
    {
        $internship = Internship::create(['id_magang' => 'FIK2', 'nim' => '31.2', 'student_name' => 'MHS', 'student_email' => 'm2@test.test', 'study_program' => 'IF', 'company_name' => 'PT', 'fik_status' => 'approved']);

        $this->get("/admin/nilai/{$internship->id}/export")->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['role' => 'admin_prodi']))->get("/admin/nilai/{$internship->id}/export")->assertNotFound();
    }
}
