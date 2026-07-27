<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use Illuminate\Support\Facades\Storage;

class PublicProposalController extends Controller
{
    public function download(Proposal $proposal)
    {
        abort_unless(request()->hasValidSignature(), 403, 'Link proposal tidak valid atau sudah kedaluwarsa.');
        abort_unless($proposal->status === 'approved', 404, 'Proposal belum disetujui.');
        abort_unless($proposal->document_path && Storage::disk('local')->exists($proposal->document_path), 404);

        return Storage::disk('local')->download($proposal->document_path, $proposal->document_name ?? 'Proposal-Magang.doc');
    }
}
