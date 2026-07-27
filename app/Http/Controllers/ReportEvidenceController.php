<?php

namespace App\Http\Controllers;

use App\Models\WorkflowForm;
use Illuminate\Support\Facades\Storage;

class ReportEvidenceController extends Controller
{
    public function __invoke(WorkflowForm $workflowForm, string $type, int $index)
    {
        abort_unless(request()->hasValidSignature(), 403);
        abort_unless($workflowForm->form_key === 'laporan-magang', 404);
        $path = $type === 'certificate' ? ($workflowForm->data['certificate_path'] ?? null) : ($workflowForm->data['photo_paths'][$index] ?? null);
        abort_unless(in_array($type, ['photo', 'certificate'], true) && $path && Storage::disk('local')->exists($path), 404);
        return Storage::disk('local')->response($path);
    }
}
