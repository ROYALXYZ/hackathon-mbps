<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$i = App\Models\Internship::find(1);
if ($i) {
    $i->proposal()->delete();
    $i->conversionProposal()->delete();
    App\Models\WorkflowForm::where('internship_id', 1)->delete();
    $i->workflowEvents()->where('phase', '!=', 'pengajuan_id')->delete();
    echo "Reset successful!\n";
} else {
    echo "Internship not found.\n";
}
