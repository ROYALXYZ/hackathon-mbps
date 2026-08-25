<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\WorkflowForm;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class StudentDashboardController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $internship = Internship::with(['proposal', 'workflowEvents' => fn ($query) => $query->latest('occurred_at')])
            ->findOrFail($request->session()->get('student_internship_id'));
        $release = WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'rilis-nilai', 'status' => 'released'])->first();
        $workflowForms = WorkflowForm::where('internship_id', $internship->id)->pluck('status', 'form_key');
        $fikStatuses = collect(['pengantar', 'dpl', 'terima-kasih'])->mapWithKeys(fn ($phase) => [$phase => $internship->workflowEvents()->where('phase', $phase)->latest('id')->value('status')]);

        return Inertia::render('Mahasiswa/Dashboard', ['internship' => $internship, 'release' => $release, 'proposal' => $internship->proposal, 'fikStatuses' => $fikStatuses, 'workflowForms' => $workflowForms]);
    }

    public function profile(Request $request): Response
    {
        return Inertia::render('Mahasiswa/Profil', ['internship' => Internship::findOrFail($request->session()->get('student_internship_id'))]);
    }
}
