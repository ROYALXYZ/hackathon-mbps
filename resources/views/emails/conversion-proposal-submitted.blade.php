<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usulan Konversi Baru</title>
    <style>
        body { margin: 0; background: #f5f3ff; color: #263044; font-family: Arial, Helvetica, sans-serif; }
        .page { width: 100%; padding: 32px 12px; }
        .card { max-width: 760px; margin: 0 auto; background: #fff; border: 1px solid #e8e1f1; border-radius: 18px; overflow: hidden; }
        .header { padding: 28px 32px; background: #4a1a60; color: #fff; }
        .eyebrow { margin: 0 0 8px; color: #dec9ed; font-size: 12px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        h1 { margin: 0; font-size: 24px; line-height: 1.25; }
        .content { padding: 28px 32px; }
        .intro { margin: 0 0 22px; font-size: 15px; line-height: 1.6; }
        .meta { width: 100%; margin-bottom: 24px; border-collapse: separate; border-spacing: 0; border: 1px solid #e8e1f1; border-radius: 12px; overflow: hidden; }
        .meta td { padding: 12px 14px; border-bottom: 1px solid #eeeaf4; font-size: 13px; }
        .meta tr:last-child td { border-bottom: 0; }
        .meta td:first-child { width: 35%; color: #6b6680; font-weight: bold; }
        h2 { margin: 0 0 12px; color: #4a1a60; font-size: 16px; }
        .items { width: 100%; border-collapse: collapse; font-size: 12px; }
        .items th { padding: 11px 9px; background: #f0eafa; color: #4a1a60; text-align: left; }
        .items td { padding: 12px 9px; border-bottom: 1px solid #eeeaf4; vertical-align: top; line-height: 1.45; }
        .items tr:last-child td { border-bottom: 0; }
        .muted { color: #6b6680; }
        .footer { padding: 18px 32px; background: #faf9fc; color: #777187; font-size: 11px; line-height: 1.5; }
        .actions { margin: 28px 0 0; text-align: center; }
        .action { display: inline-block; margin: 4px; padding: 12px 16px; border-radius: 9px; color: #fff !important; font-size: 12px; font-weight: bold; text-decoration: none; }
        .approve { background: #15803d; } .revision { background: #b45309; } .reject { background: #b91c1c; }
        @media only screen and (max-width: 640px) { .page { padding: 12px 0; } .header, .content, .footer { padding-left: 18px; padding-right: 18px; } .items { font-size: 11px; } .items th, .items td { padding: 8px 5px; } }
    </style>
</head>
<body>
<div class="page">
    <div class="card">
        <div class="header">
            <p class="eyebrow">RAMA · Review DPL</p>
            <h1>Usulan Konversi Baru</h1>
        </div>
        <div class="content">
            <p class="intro">Usulan konversi dari <strong>{{ $internship->student_name }}</strong> sudah dikirim dan menunggu review Anda.</p>
            <table class="meta" role="presentation">
                <tr><td>Mahasiswa</td><td>{{ $internship->student_name }}</td></tr>
                <tr><td>ID Magang</td><td>{{ $internship->id_magang }}</td></tr>
                <tr><td>Perusahaan</td><td>{{ $internship->company_name }}</td></tr>
            </table>
            <div class="actions">
                <a class="action approve" href="{{ $reviewUrls['approved'] }}">Setujui</a>
                <a class="action revision" href="{{ $reviewUrls['revision'] }}">Minta Revisi</a>
                <a class="action reject" href="{{ $reviewUrls['rejected'] }}">Tolak</a>
            </div>
            <p class="muted" style="font-size: 11px; margin-top: 16px;">Link berlaku 7 hari. Anda akan diminta mengonfirmasi keputusan di halaman RAMA.</p>

            <h2>Detail Usulan Tahap 11</h2>
            <table class="items">
                <thead><tr><th>MK</th><th>CPMK</th><th>Aktivitas</th><th>Objective / Kesesuaian</th><th>Jam</th></tr></thead>
                <tbody>
                @forelse ($internship->conversionProposal?->items ?? [] as $item)
                    <tr>
                        <td><strong>{{ $item->course?->code }}</strong><br>{{ $item->course?->name }}</td>
                        <td>
                            @foreach ($item->course?->outcomes?->whereIn('id', $item->outcome_ids ?? []) ?? [] as $outcome)
                                <span>CPMK {{ $outcome->position }}: {{ $outcome->description }}</span>@if (!$loop->last)<br>@endif
                            @endforeach
                        </td>
                        <td>{{ $item->activity }}</td>
                        <td>{{ $item->objective }}</td>
                        <td>{{ $item->hours }} jam</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="muted">Detail usulan belum tersedia.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="footer">Silakan review usulan konversi pada sistem RAMA. Email ini dikirim melalui Mailpit untuk simulasi lokal.</div>
    </div>
</div>
</body>
</html>
