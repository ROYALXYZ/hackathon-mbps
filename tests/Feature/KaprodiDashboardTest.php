<?php

namespace Tests\Feature;

use App\Models\Internship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KaprodiDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_kaprodi_can_open_each_dashboard_section(): void
    {
        $kaprodi = User::factory()->create(['role' => 'kaprodi', 'email_verified_at' => now()]);
        Internship::create(['id_magang' => 'FIK1', 'nim' => '31.1', 'student_name' => 'MHS', 'student_email' => 'm@test.test', 'study_program' => 'IF', 'company_name' => 'PT Mitra', 'fik_status' => 'approved']);

        $this->actingAs($kaprodi)->get('/kaprodi')->assertInertia(fn ($page) => $page->component('Kaprodi/Dashboard')->where('summary.students', 1)->where('topPartners.0.name', 'PT Mitra'));
        $this->actingAs($kaprodi)->get('/kaprodi/mahasiswa')->assertInertia(fn ($page) => $page->component('Kaprodi/Monitoring/Mahasiswa')->where('students.0.name', 'MHS'));
        $this->actingAs($kaprodi)->get('/kaprodi/mitra')->assertInertia(fn ($page) => $page->component('Kaprodi/Monitoring/Mitra')->where('partners.0.students', 1));
    }

    public function test_admin_prodi_cannot_open_kaprodi_sections(): void
    {
        $admin = User::factory()->create(['role' => 'admin_prodi', 'email_verified_at' => now()]);

        $this->actingAs($admin)->get('/kaprodi/mahasiswa')->assertForbidden();
        $this->actingAs($admin)->get('/kaprodi/mitra')->assertForbidden();
    }
}
