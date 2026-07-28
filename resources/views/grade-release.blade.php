<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nilai Konversi - {{ $internship->nim }}</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        * { box-sizing: border-box; }
        body { margin: 0; color: #172033; font: 12px Arial, sans-serif; }
        .toolbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 18px; padding: 12px; background: #f3e8ff; border-radius: 8px; }
        button { border: 0; border-radius: 7px; padding: 9px 15px; color: white; background: #6d28d9; font-weight: 700; cursor: pointer; }
        h1 { margin: 0 0 5px; color: #3b0764; font-size: 22px; }
        .meta { margin: 0 0 18px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { border: 1px solid #cbd5e1; padding: 7px; text-align: left; vertical-align: top; overflow-wrap: anywhere; }
        th { background: #f3e8ff; color: #3b0764; }
        .score { text-align: center; font-weight: 700; }
        .cpmk div + div { margin-top: 5px; }
        .footer { margin-top: 14px; color: #475569; font-size: 10px; }
        @media print { .toolbar { display: none; } }
    </style>
</head>
<body>
    <div class="toolbar"><strong>Pratinjau PDF Nilai Konversi</strong><button type="button" onclick="window.print()">Simpan sebagai PDF</button></div>
    <h1>Nilai Konversi Magang</h1>
    <p class="meta">
        <strong>Mahasiswa:</strong> {{ $internship->student_name }}<br>
        <strong>NIM:</strong> {{ $internship->nim }} &nbsp; <strong>ID Magang:</strong> {{ $internship->id_magang }}<br>
        <strong>Program Studi:</strong> {{ $internship->study_program }}
    </p>
    <table>
        <thead><tr><th style="width:8%">Kode</th><th style="width:13%">Mata Kuliah</th><th style="width:5%">SKS</th><th style="width:27%">CPMK</th><th style="width:19%">Objective</th><th style="width:7%">Durasi</th><th style="width:6%">Mitra</th><th style="width:6%">DPL</th><th style="width:6%">Angka</th><th style="width:5%">Huruf</th></tr></thead>
        <tbody>
        @foreach ($grades as $grade)
            <tr><td><strong>{{ $grade['course_code'] }}</strong></td><td>{{ $grade['course_name'] }}</td><td class="score">{{ $grade['credits'] }}</td><td class="cpmk">@foreach ($grade['cpmk'] as $cpmk)<div>{{ $cpmk }}</div>@endforeach</td><td>{{ $grade['objective'] }}</td><td>{{ $grade['duration'] }} jam</td><td class="score">{{ $grade['partner_score'] }}</td><td class="score">{{ $grade['dpl_score'] }}</td><td class="score">{{ $grade['final_score'] }}</td><td class="score">{{ $grade['letter'] }}</td></tr>
        @endforeach
        </tbody>
    </table>
    <p class="footer">Nilai akhir = 70% Mitra + 30% DPL. Dirilis oleh {{ $releasedBy }} pada {{ \Illuminate\Support\Carbon::parse($releasedAt)->translatedFormat('d F Y H:i') }}.</p>
</body>
</html>
