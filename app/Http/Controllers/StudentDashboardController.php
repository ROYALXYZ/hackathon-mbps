<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentDashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $internship = Internship::with(['workflowEvents' => fn ($query) => $query->latest('occurred_at')])
            ->findOrFail($request->session()->get('student_internship_id'));
        return Inertia::render('StudentDashboard', ['internship' => $internship]);
    }

    public function profile(Request $request): Response
    {
        return Inertia::render('StudentProfile', ['internship' => Internship::findOrFail($request->session()->get('student_internship_id'))]);
    }
}
