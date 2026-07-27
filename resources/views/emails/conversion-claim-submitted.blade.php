<!doctype html>
<html lang="id"><body style="font-family:Arial,sans-serif;color:#1e293b">
<h2 style="color:#702B8C">Pengajuan Konversi Magang</h2>
<p><strong>{{ $internship->student_name }}</strong> ({{ $internship->nim }}) telah mengajukan konversi magang untuk direview.</p>
@foreach($items as $item)
<div style="margin:16px 0;padding:16px;border:1px solid #e2e8f0;border-radius:10px">
<strong>{{ $item['course'] }}</strong><br>
<span>{{ $item['cpmk'] }}</span>
<p><strong>Bukti aktivitas:</strong><br>{!! nl2br(e($item['evidence'])) !!}</p>
</div>
@endforeach
<div style="margin:20px 0;padding:18px;background:#f8fafc;border-radius:10px">
<h3 style="margin-top:0;color:#702B8C">Bukti Pendukung Penilaian</h3>
@if($evidence['attendance'])<p><strong>Presensi:</strong> <a href="{{ $evidence['attendance'] }}">Buka bukti presensi</a></p>@endif
@if($evidence['summary'])<p><strong>Ringkasan kegiatan:</strong><br>{!! nl2br(e($evidence['summary'])) !!}</p>@endif
@if($evidence['conclusion'])<p><strong>Kesimpulan:</strong><br>{!! nl2br(e($evidence['conclusion'])) !!}</p>@endif
@foreach($evidence['photos'] as $index=>$url)<a href="{{ $url }}" style="display:inline-block;margin:4px 8px 4px 0">Foto dokumentasi {{ $index+1 }}</a>@endforeach
@if($evidence['certificate'])<p><a href="{{ $evidence['certificate'] }}">Buka sertifikat</a></p>@endif
@if(count($evidence['logbook']))<h4>Logbook</h4>@foreach($evidence['logbook'] as $entry)<p><strong>{{ $entry['tanggal']??'-' }}</strong> · {{ $entry['kegiatan']??'-' }}<br><span style="color:#64748b">Hasil: {{ $entry['hasil']??'-' }}</span></p>@endforeach @endif
</div>
<p style="text-align:center;margin-top:24px">
<a href="{{ $reviewUrls['approved'] }}" style="display:inline-block;margin:4px;padding:12px 16px;border-radius:9px;background:#15803d;color:#fff;text-decoration:none;font-weight:bold">Beri Nilai & Setujui</a>
<a href="{{ $reviewUrls['revision'] }}" style="display:inline-block;margin:4px;padding:12px 16px;border-radius:9px;background:#b45309;color:#fff;text-decoration:none;font-weight:bold">Minta Revisi</a>
<a href="{{ $reviewUrls['rejected'] }}" style="display:inline-block;margin:4px;padding:12px 16px;border-radius:9px;background:#b91c1c;color:#fff;text-decoration:none;font-weight:bold">Tolak</a>
</p>
<p style="color:#64748b;font-size:12px">Link berlaku 7 hari. Tidak perlu login; konfirmasi keputusan pada halaman yang terbuka.</p>
</body></html>
