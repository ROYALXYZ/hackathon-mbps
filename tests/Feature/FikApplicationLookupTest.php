<?php

namespace Tests\Feature;

use App\Models\Internship;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FikApplicationLookupTest extends TestCase
{
    use RefreshDatabase;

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
