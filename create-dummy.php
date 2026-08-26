<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$internship = App\Models\Internship::firstOrCreate(
    ['nim' => '31.11.0002'],
    [
        'id_magang' => 'FIK0000012',
        'student_name' => 'MHS 2',
        'student_email' => 'mhs2@students.amikom.ac.id',
        'study_program' => 'S1 Informatika',
        'internship_type' => 'Magang Mandiri',
        'company_name' => 'PT Dummy Tech Indonesia',
        'company_address' => 'Jl. Dummy No. 2, Yogyakarta',
        'pic_name' => 'Bapak Dummy',
        'pic_title' => 'HR Manager',
        'start_date' => '2026-09-01',
        'end_date' => '2026-11-30',
        'period_months' => 3,
        'semester' => 'Ganjil',
        'academic_year' => '2026/2027',
        'fik_status' => 'approved',
    ]
);

// Create the first FIK flow event (ID diterbitkan) so they start at Onboarding Tahap 2
App\Models\WorkflowEvent::firstOrCreate(
    [
        'internship_id' => $internship->id,
        'phase' => 'pengajuan_id',
    ],
    [
        'status' => 'approved',
        'actor_type' => 'fik',
        'actor_name' => 'FIK',
        'note' => 'ID Magang diterbitkan.',
        'occurred_at' => now(),
    ]
);

echo "Dummy student created! NIM: 31.11.0002 | ID Magang: FIK0000012\n";
