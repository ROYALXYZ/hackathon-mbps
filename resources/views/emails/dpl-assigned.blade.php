<h1>Dosen Pembimbing Lapangan telah ditetapkan</h1>
<p>Halo {{ $internship->student_name }},</p>
<p>DPL untuk magang dengan ID <strong>{{ $internship->id_magang }}</strong> telah ditetapkan:</p>
<p><strong>{{ $internship->dpl_name ?? 'Dosen Pembimbing Dummy' }}</strong><br>{{ $internship->dpl_email ?? '-' }}</p>
<p>Email ini adalah simulasi lokal RAMA melalui Mailpit.</p>
