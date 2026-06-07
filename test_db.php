<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pengajuans = App\Models\Pengajuan::where('status', 'disetujui')->with('approval')->get();
foreach ($pengajuans as $p) {
    echo "ID: {$p->id} | Approval: " . ($p->approval ? 'YES' : 'NO') . " | PDF: " . ($p->approval ? $p->approval->file_pdf : 'N/A') . "\n";
}
