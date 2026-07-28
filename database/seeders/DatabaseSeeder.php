<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Internship;
use App\Models\User;
use App\Models\WorkflowEvent;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $catalog = json_decode(file_get_contents(database_path('data/courses.json')), true, 512, JSON_THROW_ON_ERROR);
        User::query()->updateOrCreate(['email' => 'prodi@amikom.ac.id'], ['name' => 'Admin Prodi', 'role' => 'admin_prodi', 'password' => Hash::make('password')]);
        User::query()->updateOrCreate(['email' => 'kaprodi@amikom.ac.id'], ['name' => 'Kaprodi Informatika', 'role' => 'kaprodi', 'password' => Hash::make('password')]);

        $internship = Internship::query()->updateOrCreate(['nim' => '31.11.0001'], [
            'id_magang' => 'FIK0000011', 'student_name' => 'MHS 1', 'student_email' => 'mhs@students.amikom.ac.id',
            'study_program' => 'S1 Informatika', 'internship_type' => 'Magang Mandiri',
            'company_name' => 'Development Specialist Human Resources ENI Indonesia',
            'company_address' => 'Pondok Indah Office Tower 3, Jakarta Selatan',
            'pic_name' => 'Hendri Kurniawan', 'pic_title' => 'Engineering Manager',
            'start_date' => '2026-08-24', 'end_date' => '2026-10-31', 'period_months' => 2,
            'semester' => 'Genap', 'academic_year' => '2025/2026', 'fik_status' => 'approved',
            'cover_letter_url' => 'https://drive.google.com/file/d/example', 'dpl_name' => 'Arifiyanto Hadinegoro, S.Kom., M.T.',
            'dpl_email' => 'arifiyanto@amikom.ac.id', 'fik_synced_at' => Carbon::parse('2026-01-02 09:21:00'),
        ]);

        Internship::query()->updateOrCreate(['nim' => '31.11.0002'], [
            'id_magang' => null, 'student_name' => 'MHS 2', 'student_email' => 'mhs2@students.amikom.ac.id',
            'study_program' => 'S1 Informatika', 'internship_type' => 'Magang Mandiri',
            'company_name' => 'PT Teknologi Nusantara', 'company_address' => 'Yogyakarta',
            'semester' => 'Genap', 'academic_year' => '2025/2026', 'fik_status' => 'processing',
            'fik_flow_status' => 'Form FIK diproses', 'fik_synced_at' => now(),
        ]);

        WorkflowEvent::query()->updateOrCreate(['internship_id' => $internship->id, 'phase' => 'pengajuan_id', 'status' => 'approved'], [
            'actor_type' => 'fik', 'actor_name' => 'FIK', 'note' => 'ID Magang diterbitkan.', 'occurred_at' => Carbon::parse('2026-01-02 09:21:00'),
        ]);

        foreach ($catalog as $item) {
            $course = Course::query()->updateOrCreate(['code' => $item['kode']], ['name' => $item['nama'], 'credits' => $item['sks']]);
            foreach ($item['cpmk'] as $position => $description) {
                $course->outcomes()->updateOrCreate(['position' => $position + 1], ['description' => $description]);
            }
        }
    }
}
