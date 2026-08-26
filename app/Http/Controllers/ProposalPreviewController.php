<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ProposalPreviewController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $internship = Internship::with('proposal')->findOrFail($request->session()->get('student_internship_id'));
        $proposal = $internship->proposal;
        if ($proposal?->conversion_rows) $proposal->conversion_rows = collect($proposal->conversion_rows)->map(function ($row) { $course = \App\Models\Course::with('outcomes')->find($row['course_id']); return ['course' => ($course?->code ?? '-').' · '.($course?->name ?? '-'), 'credits' => $course?->credits ?? 0, 'activity' => $row['activity'], 'hours' => $row['hours'], 'cpmk' => $course?->outcomes->whereIn('id', $row['outcome_ids'])->pluck('description')->implode('; ') ?? '-']; })->values()->all();
        return Inertia::render('Mahasiswa/Proposal/Preview', ['internship' => $internship, 'proposal' => $proposal]);
    }
}
