<?php

namespace Tests\Feature;

use App\Models\Internship;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_login_redirects_to_student_dashboard(): void
    {
        $internship = Internship::create([
            'id_magang' => 'FIK1',
            'nim' => '31.1',
            'student_name' => 'MHS',
            'student_email' => 'mhs@test.test',
            'study_program' => 'IF',
            'company_name' => 'PT',
            'fik_status' => 'approved',
        ]);

        $response = $this->withSession(['url.intended' => '/dashboard'])->post('/masuk/mahasiswa', [
            'nim' => $internship->nim,
            'id_magang' => $internship->id_magang,
        ]);

        $response->assertRedirect('/mahasiswa/dashboard');
        $response->assertSessionHas('student_internship_id', $internship->id);
    }

    public function test_student_logout_clears_student_session(): void
    {
        $response = $this->withSession(['student_internship_id' => 123])->post('/mahasiswa/logout');

        $response->assertRedirect('/masuk');
        $response->assertSessionMissing('student_internship_id');
    }
}
