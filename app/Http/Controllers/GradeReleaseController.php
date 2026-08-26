<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\WorkflowEvent;
use App\Models\WorkflowForm;
use Illuminate\Http\Request;

class GradeReleaseController extends Controller
{
    public function index()
    {
        $students = Internship::with('conversionProposal.items.course.outcomes')->get()->map(fn ($i) => ['id' => $i->id, 'student_name' => $i->student_name, 'nim' => $i->nim, 'id_magang' => $i->id_magang, 'grades' => $this->grades($i), 'release' => WorkflowForm::where(['internship_id' => $i->id, 'form_key' => 'rilis-nilai'])->first()])->filter(fn ($s) => count($s['grades']))->values();

        return inertia('AdminProdi/Nilai/Rilis', compact('students'));
    }

    public function store(Request $request, Internship $internship)
    {
        abort_if(WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'rilis-nilai', 'status' => 'released'])->exists(), 409, 'Nilai sudah dirilis.');
        $grades = $this->grades($internship->load('conversionProposal.items.course.outcomes'));
        abort_if(empty($grades) || collect($grades)->contains(fn ($g) => $g['final_score'] === null), 422, 'Nilai Mitra dan DPL belum lengkap.');
        WorkflowForm::create(['internship_id' => $internship->id, 'form_key' => 'rilis-nilai', 'status' => 'released', 'data' => ['grades' => $grades, 'released_at' => now()->toISOString(), 'released_by' => $request->user()->name]]);
        WorkflowEvent::create(['internship_id' => $internship->id, 'phase' => 'rilis-nilai', 'status' => 'released', 'actor_type' => 'admin_prodi', 'actor_name' => $request->user()->name, 'note' => 'Nilai akhir konversi telah dirilis Admin Prodi.', 'occurred_at' => now()]);

        return back()->with('success', 'Nilai mata kuliah berhasil dirilis.');
    }

    public function export(Internship $internship)
    {
        $release = WorkflowForm::where(['internship_id' => $internship->id, 'form_key' => 'rilis-nilai', 'status' => 'released'])->firstOrFail();

        return view('grade-release', [
            'internship' => $internship,
            'grades' => $release->data['grades'],
            'releasedAt' => $release->data['released_at'],
            'releasedBy' => $release->data['released_by'],
        ]);
    }

    private function grades(Internship $i): array
    {
        $conversion = $i->conversionProposal;
        if (! $conversion) {
            return [];
        }
        $partner = WorkflowForm::where(['internship_id' => $i->id, 'form_key' => 'penilaian-mitra', 'status' => 'completed'])->first()?->data['items'] ?? [];
        $dpl = WorkflowForm::where(['internship_id' => $i->id, 'form_key' => 'klaim-nilai', 'status' => 'approved'])->first()?->data['items'] ?? [];
        $ps = collect($partner)->flatMap(fn ($x) => collect($x['outcomes'])->mapWithKeys(fn ($o) => ['cpmk:'.$o['id'] => $o['score']]));
        $ds = collect($dpl)->mapWithKeys(fn ($x) => ['cpmk:'.$x['outcome_id'] => $x['score']]);

        return $conversion->items->map(function ($item) use ($ps, $ds) {
            $out = $item->course->outcomes->whereIn('id', $item->outcome_ids);
            $m = $out->pluck('id')->map(fn ($id) => $ps->get('cpmk:'.$id))->filter(fn ($v) => $v !== null);
            $d = $out->pluck('id')->map(fn ($id) => $ds->get('cpmk:'.$id))->filter(fn ($v) => $v !== null);
            $ok = $out->isNotEmpty() && $m->count() === $out->count() && $d->count() === $out->count();
            $score = $ok ? round($m->avg() * .7 + $d->avg() * .3, 2) : null;

            return ['course_code' => $item->course->code, 'course_name' => $item->course->name, 'credits' => $item->course->credits, 'cpmk' => $out->map(fn ($o) => 'CPMK '.$o->position.': '.$o->description)->values()->all(), 'objective' => $item->objective, 'duration' => $item->hours, 'partner_score' => $ok ? round($m->avg(), 2) : null, 'dpl_score' => $ok ? round($d->avg(), 2) : null, 'final_score' => $score, 'letter' => $score === null ? null : ($score >= 81 ? 'A' : ($score >= 61 ? 'B' : ($score >= 41 ? 'C' : ($score >= 21 ? 'D' : 'E'))))];
        })->all();
    }
}
