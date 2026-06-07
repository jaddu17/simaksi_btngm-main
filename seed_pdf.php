<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pengajuan = App\Models\Pengajuan::where('status', 'disetujui')->first();
if ($pengajuan) {
    $approval = App\Models\SimaksiApproval::updateOrCreate(
        ['pengajuan_id' => $pengajuan->id],
        [
            'nomor_surat' => 'SI. 01/T.36/TU/LIT.0.0/02/2026',
            'kode_surat' => 'LIT.0.0',
            'tanggal_terbit' => now(),
            'tarif_pnbp' => 0,
            'file_pdf' => 'simaksi_pdfs/test.pdf'
        ]
    );
    echo "Successfully generated dummy PDF data for Pengajuan ID: {$pengajuan->id}\n";
} else {
    echo "No disetujui pengajuan found.\n";
}
