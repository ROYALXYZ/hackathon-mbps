<?php

namespace App\Http\Controllers;

use App\Mail\StudentActivationEmail;
use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;

class StudentActivationController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'nim' => ['required', 'string'],
        ]);

        $internship = Internship::where('nim', $data['nim'])->whereNotNull('id_magang')->first();

        if (! $internship) {
            return back()->withErrors(['nim' => 'NIM tidak ditemukan atau belum memiliki ID Magang.']);
        }

        if ($internship->activated_at) {
            return back()->withErrors(['nim' => 'Akun sudah pernah diaktifkan. Silakan langsung login.']);
        }

        $token = Str::random(64);
        $request->session()->put("activation_token_{$internship->id}", $token);

        Mail::to($internship->student_email)->send(new StudentActivationEmail($internship, $token));

        return back()->with('success', 'Link aktivasi telah dikirim ke email ' . $internship->student_email . '. Silakan cek inbox atau spam.');
    }

    public function form(Internship $internship, string $token)
    {
        $sessionToken = request()->session()->get("activation_token_{$internship->id}");

        if ($sessionToken !== $token) {
            abort(403, 'Link aktivasi tidak valid atau sudah kedaluwarsa.');
        }

        if ($internship->activated_at) {
            return redirect()->route('rama.login')->with('error', 'Akun sudah diaktifkan.');
        }

        return Inertia::render('Mahasiswa/Activate', [
            'internship' => [
                'id' => $internship->id,
                'nim' => $internship->nim,
                'student_name' => $internship->student_name,
                'student_email' => $internship->student_email,
                'id_magang' => $internship->id_magang,
            ],
            'token' => $token,
        ]);
    }

    public function activate(Request $request, Internship $internship, string $token)
    {
        $sessionToken = $request->session()->get("activation_token_{$internship->id}");

        if ($sessionToken !== $token) {
            abort(403, 'Link aktivasi tidak valid atau sudah kedaluwarsa.');
        }

        if ($internship->activated_at) {
            return redirect()->route('rama.login')->with('error', 'Akun sudah diaktifkan.');
        }

        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $internship->update([
            'password' => $data['password'],
            'activated_at' => now(),
        ]);

        $request->session()->forget("activation_token_{$internship->id}");

        return redirect()->route('rama.login')->with('success', 'Akun berhasil diaktifkan! Silakan login dengan NIM dan password yang baru dibuat.');
    }
}
