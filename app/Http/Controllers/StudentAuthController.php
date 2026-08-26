<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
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
        $data = $request->validate(['nim' => ['required', 'string'], 'id_magang' => ['required', 'string']]);
        $internship = Internship::where('nim', $data['nim'])->where('id_magang', $data['id_magang'])->first();
        if (! $internship) return back()->withErrors(['nim' => 'NIM atau ID Magang tidak sesuai.']);
        $request->session()->regenerate();
        $request->session()->put('student_internship_id', $internship->id);
        return redirect()->route('student.dashboard');
    }
}
