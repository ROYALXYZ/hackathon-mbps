<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\Proposal;
use App\Models\WorkflowForm;
use Illuminate\Support\Collection;
use Inertia\Inertia;
use Inertia\Response;

class KaprodiDashboardController extends Controller
{
    public function index(): Response
    {
        $released = WorkflowForm::where(['form_key' => 'rilis-nilai', 'status' => 'released'])->count();

        return Inertia::render('Kaprodi/Dashboard', [
            'summary' => [
                'students' => Internship::count(),
                'fikApproved' => Internship::where('fik_status', 'approved')->count(),
                'pendingProposals' => Proposal::where('status', 'submitted')->count(),
                'releasedGrades' => $released,
            ],
            'topPartners' => $this->partners()->take(5)->values(),
        ]);
    }

    public function students(): Response
    {
        $releasedIds = WorkflowForm::where(['form_key' => 'rilis-nilai', 'status' => 'released'])->pluck('internship_id');
        $students = Internship::with('proposal')->latest('id')->get()->map(fn (Internship $internship) => [
            'id' => $internship->id,
            'name' => $internship->student_name,
            'nim' => $internship->nim,
            'company' => $internship->company_name,
            'fikStatus' => $internship->fik_status,
            'proposalStatus' => $internship->proposal?->status ?? 'draft',
            'gradeStatus' => $releasedIds->contains($internship->id) ? 'released' : 'pending',
        ]);

        return Inertia::render('Kaprodi/Monitoring/Mahasiswa', compact('students'));
    }

    public function partnersPage(): Response
    {
        return Inertia::render('Kaprodi/Monitoring/Mitra', ['partners' => $this->partners()->values()]);
    }

    private function partners(): Collection
    {
        return Internship::query()->get(['company_name', 'fik_status'])->groupBy('company_name')->map(fn (Collection $items, string $name) => [
            'name' => $name,
            'students' => $items->count(),
            'approved' => $items->where('fik_status', 'approved')->count(),
        ])->sortByDesc('students');
    }
}
