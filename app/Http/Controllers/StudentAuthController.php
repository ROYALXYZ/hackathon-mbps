<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class StudentAuthController extends Controller
{
    public function create(): Response
    {
        return Inertia::render('Mahasiswa/Login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nim' => ['required', 'string'],
            'id_magang' => ['required_without:password', 'nullable', 'string'],
            'password' => ['required_without:id_magang', 'nullable', 'string'],
        ]);

        $internship = Internship::where('nim', $data['nim'])->first();

        if (! $internship) {
            return back()->withErrors(['nim' => 'NIM tidak ditemukan.']);
        }

        if (! $internship->id_magang) {
            return back()->withErrors(['nim' => 'NIM belum memiliki ID Magang.']);
        }

        if ($internship->activated_at && isset($data['password'])) {
            if (! Hash::check($data['password'], $internship->password)) {
                return back()->withErrors(['password' => 'Password salah.']);
            }
        } elseif (isset($data['id_magang'])) {
            if ($internship->id_magang !== $data['id_magang']) {
                return back()->withErrors(['nim' => 'NIM atau ID Magang tidak sesuai.']);
            }
        } else {
            return back()->withErrors(['nim' => 'Akun sudah diaktifkan. Gunakan password untuk login.']);
        }

        $request->session()->regenerate();
        $request->session()->put('student_internship_id', $internship->id);

        return redirect()->route('student.dashboard');
    }
}
