<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Internship;
use Illuminate\Http\JsonResponse;

class FikApplicationController extends Controller
{
    public function show(string $nim): JsonResponse
    {
        $internship = Internship::where('nim', $nim)->first();

        if (! $internship) {
            return response()->json(['message' => 'Pengajuan FIK tidak ditemukan.'], 404);
        }

        return response()->json(['data' => [
            'nim' => $internship->nim,
            'student_name' => $internship->student_name,
            'status' => $internship->fik_status,
            'id_magang' => $internship->id_magang,
            'company_name' => $internship->company_name,
            'updated_at' => $internship->fik_synced_at?->toIso8601String(),
        ]]);
    }
}
