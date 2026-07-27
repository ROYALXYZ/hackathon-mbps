<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\Proposal;
use Inertia\Inertia;
use Inertia\Response;

class KaprodiDashboardController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('KaprodiDashboard', ['total' => Internship::count(), 'approved' => Internship::where('fik_status', 'approved')->count(), 'pending' => Proposal::where('status', 'submitted')->count(), 'partners' => Internship::select('company_name')->distinct()->pluck('company_name')]);
    }
}
