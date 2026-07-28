<?php

namespace Tests\Feature;

use App\Models\Internship;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_tracking_shows_processing_state_before_internship_id_is_issued(): void
    {
        Internship::create(['id_magang' => null, 'nim' => '31.11.0002', 'student_name' => 'MHS 2', 'student_email' => 'mhs2@test.test', 'study_program' => 'IF', 'company_name' => 'PT Mitra', 'fik_status' => 'processing']);

        $this->get('/lacak-pengajuan?nim=31.11.0002')->assertInertia(fn ($page) => $page
            ->component('Tracking')
            ->where('application.nim', '31.11.0002')
            ->where('application.id_magang', null)
            ->where('application.fik_status', 'processing'));
    }

    public function test_tracking_shows_issued_internship_id(): void
    {
        Internship::create(['id_magang' => 'FIK1', 'nim' => '31.11.0001', 'student_name' => 'MHS 1', 'student_email' => 'mhs1@test.test', 'study_program' => 'IF', 'company_name' => 'PT Mitra', 'fik_status' => 'approved']);

        $this->get('/lacak-pengajuan?nim=31.11.0001')->assertInertia(fn ($page) => $page->where('application.id_magang', 'FIK1'));
    }
}
