<?php

namespace App\Http\Controllers;

use App\Models\Internship;
use App\Models\Proposal;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class ProposalController extends Controller
{
    public function edit(Request $request)
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));
        $current = Proposal::where('internship_id', $internship->id)->first();
        abort_if(in_array($current?->status, ['submitted', 'approved', 'rejected'], true), 409, 'Proposal tidak dapat diubah pada status ini.');
        return inertia('Mahasiswa/Proposal/Form', ['internship' => $internship, 'proposal' => $internship->proposal, 'courses' => \App\Models\Course::with('outcomes')->orderBy('code')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $internship = Internship::findOrFail($request->session()->get('student_internship_id'));
        $rules = [
            'duration_months' => ['required', 'integer', 'min:1', 'max:12'], 'pic_email' => ['required', 'email'], 'pic_phone' => ['required', 'string', 'max:30'], 'student_phone' => ['required', 'string', 'max:30'],
            'reason' => ['required', 'string'], 'description' => ['required', 'string'], 'skills' => ['required', 'string'], 'conversion_rows' => ['required', 'array', 'min:1', 'max:8'], 'conversion_rows.*.course_id' => ['required','integer','exists:courses,id','distinct'], 'conversion_rows.*.outcome_ids' => ['required','array','min:1'], 'conversion_rows.*.outcome_ids.*' => ['integer','exists:course_outcomes,id'], 'conversion_rows.*.activity' => ['required','string','max:1000'], 'conversion_rows.*.hours' => ['required','integer','min:1','max:10000'], 'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:5120'], 'action' => ['required', 'in:draft,preview,submit'],
        ];
        if ($request->input('action') === 'submit' && !$request->has('conversion_rows')) {
            $existing = Proposal::where('internship_id', $internship->id)->firstOrFail();
            $data = $existing->toArray(); $data['action'] = 'submit';
        } else $data = $request->validate($rules);
        $proposal = Proposal::firstOrNew(['internship_id' => $internship->id]);
        $action = $data['action']; unset($data['action']);
        $cv = $data['cv'] ?? null; unset($data['cv']);
        $proposal->fill($data);
        if (\App\Models\Course::whereIn('id', collect($data['conversion_rows'])->pluck('course_id'))->sum('credits') > 20) return back()->withErrors(['conversion_rows' => 'Total SKS maksimal 20.']);
        foreach ($data['conversion_rows'] as $index => $row) {
            $course = \App\Models\Course::with('outcomes')->findOrFail($row['course_id']);
            $selected = collect($row['outcome_ids'])->map(fn ($id) => (int) $id)->unique()->values();
            $valid = $course->outcomes->pluck('id');
            if ($selected->diff($valid)->isNotEmpty()) return back()->withErrors(["conversion_rows.$index.outcome_ids" => "CPMK pilihan tidak tersedia pada {$course->code}. Pilih ulang CPMK."])->withInput();
            $data['conversion_rows'][$index]['outcome_ids'] = $selected->all();
        }
        // Validation normalizes checkbox IDs; persist the normalized payload, not the pre-normalized fill.
        $proposal->conversion_rows = $data['conversion_rows'];
        if ($cv) { if ($proposal->cv_path) Storage::disk('local')->delete($proposal->cv_path); $proposal->cv_path = $cv->store("proposals/{$internship->id}", 'local'); }
        if (!$proposal->cv_path) return back()->withErrors(['cv' => 'CV wajib diunggah.']);
        if ($action === 'submit') {
            if ($proposal->document_path) Storage::disk('local')->delete($proposal->document_path);
            $rows = collect([
                'Nama Program Kegiatan' => $internship->internship_type,
                'Nama Instansi / Tempat Kegiatan' => $internship->company_name,
                'Alamat Instansi' => $internship->company_address,
                'Durasi Pelaksanaan' => "$proposal->duration_months bulan",
                'Tanggal Pelaksanaan' => $internship->start_date?->format('d-m-Y').' sampai '.$internship->end_date?->format('d-m-Y'),
                'Nama PIC' => $internship->pic_name, 'Jabatan PIC' => $internship->pic_title,
                'Email PIC' => $proposal->pic_email, 'No. Handphone PIC' => $proposal->pic_phone,
                'Program yang Diikuti' => $internship->internship_type,
                'Nama Mahasiswa' => $internship->student_name, 'Email Mahasiswa' => $internship->student_email,
                'NIM' => $internship->nim, 'No. Handphone Mahasiswa' => $proposal->student_phone,
            ])->map(fn ($value, $label) => '<tr><td style="width:42%;font-style:italic">'.e($label).'</td><td>'.e($value).'</td></tr>')->implode('');
            $conversion = collect($proposal->conversion_rows)->map(function ($row, $i) {
                $course = \App\Models\Course::with('outcomes')->find($row['course_id']);
                $cpmk = $course?->outcomes->whereIn('id', $row['outcome_ids'])->pluck('description')->implode('; ') ?? '-';
                return '<tr><td>'.($i + 1).'</td><td>'.e(($course?->code ?? '-').' · '.($course?->name ?? '-')).'</td><td>'.e($course?->credits ?? '-').'</td><td>'.e($row['activity']).'<br><small>CPMK: '.e($cpmk).'</small></td><td>'.e($row['hours']).'</td></tr>';
            })->implode('');
            $total = \App\Models\Course::whereIn('id', collect($proposal->conversion_rows)->pluck('course_id'))->sum('credits');
            $html = '<html><head><meta charset="utf-8"><style>body{font:11pt Arial;color:#111;margin:18mm;overflow-wrap:anywhere}table{border-collapse:collapse;width:100%;table-layout:fixed}td,th{border:1px solid #75bfe8;padding:6px;vertical-align:top;overflow-wrap:anywhere;word-break:break-word}h2{background:#34a853;border:1px solid #75bfe8;padding:6px;text-align:center;font-size:12pt}h3{border:1px solid #75bfe8;padding:6px;margin:18px 0 0;font-size:11pt}p{border:1px solid #75bfe8;border-top:0;margin:0;padding:8px;min-height:48px;white-space:pre-wrap;overflow-wrap:anywhere;word-break:break-word}small{font-size:8pt;color:#555}</style></head><body><header style="border-bottom:1px solid #000;padding-bottom:12px"><b>Universitas Amikom Yogyakarta</b><br>Fakultas Ilmu Komputer<br>Program Studi S1 Informatika</header><h2>DESKRIPSI / RENCANA KEGIATAN</h2><table>'.$rows.'</table><h3>ALASAN</h3><p>'.e($proposal->reason).'</p><h3>DESKRIPSI KEGIATAN</h3><p>'.e($proposal->description).'</p><h3>KEAHLIAN YANG DILAKUKAN</h3><p>'.e($proposal->skills).'</p><h3>LAMPIRAN</h3><p>CV: diunggah mahasiswa<br>KRS berjalan: tersedia dari data FIK<br>Transkrip nilai: tersedia dari data FIK</p><h2 style="page-break-before:always">MATA KULIAH KONVERSI</h2><p>Tuliskan mata kuliah yang diajukan untuk disetarakan/dikonversi dari kegiatan project lapangan yang berhubungan.</p><table><tr><th style="width:6%">No.</th><th style="width:24%">Nama Mata Kuliah</th><th style="width:8%">SKS</th><th style="width:48%">Kegiatan project lapangan yang berhubungan</th><th style="width:14%">SKS/JP</th></tr>'.$conversion.'<tr><th colspan="2">Jumlah SKS yang diajukan</th><th>'.$total.'</th><th colspan="2"></th></tr></table><p><br><br>Kota, Tgl Bulan Tahun<br>Mahasiswa Peserta Program<br><br><br>'.e($internship->student_name).'<br>'.e($internship->nim).'</p></body></html>';
            $proposal->document_name = "Proposal-Magang-{$internship->nim}.doc";
            $proposal->document_path = "proposals/{$internship->id}/{$proposal->document_name}";
            Storage::disk('local')->put($proposal->document_path, $html);
            $proposal->status = 'submitted'; $proposal->review_note = null; $proposal->submitted_at = now();
        } else $proposal->status = 'draft';
        $proposal->save();
        return $action === 'preview' ? redirect()->route('student.proposal.preview') : redirect()->route('student.onboarding');
    }
}
