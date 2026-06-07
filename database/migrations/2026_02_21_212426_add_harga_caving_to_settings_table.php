<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Setting::updateOrCreate(
            ['key' => 'harga_caving'],
            [
                'value' => '10000',
                'label' => 'Tarif Penelusuran Gua (Caving)',
                'description' => 'Tarif per orang per hari untuk kegiatan penelusuran gua (Caving) (Rombongan Pelajar/Mahasiswa >= 10 orang).',
            ]
        );
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Setting::where('key', 'harga_caving')->delete();
    }
};
