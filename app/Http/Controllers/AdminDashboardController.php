<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\Proposal;
use Inertia\Inertia;
use Inertia\Response;

class AdminDashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('AdminProdi/Dashboard', [
            'summary' => ['internships' => Internship::count(), 'approved' => Internship::where('fik_status', 'approved')->count(), 'pending_proposals' => Proposal::where('status', 'submitted')->count()],
            'internships' => Internship::with('proposal')->latest()->get(),
        ]);
    }
}
