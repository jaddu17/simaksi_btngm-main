<?php

namespace Database\Factories;

use App\Models\Pengajuan;
use App\Models\User;
use App\Models\JenisKegiatan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pengajuan>
 */
class PengajuanFactory extends Factory
{
    protected $model = Pengajuan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = $this->faker->randomElement(['menunggu', 'disetujui', 'revisi', 'dijadwalkan presentasi']);
        $isRevisi = ($status === 'revisi' || $status === 'menunggu') && $this->faker->boolean();

        return [
            'user_id' => User::where('is_admin', false)->first()?->id ?? 3, // fallback to adm unless we find a regular user
            'jenis_kegiatan_id' => $this->faker->numberBetween(1, 7),
            'tanggal_mulai' => $this->faker->dateTimeBetween('now', '+1 month'),
            'tanggal_selesai' => $this->faker->dateTimeBetween('+1 month', '+2 months'),
            'kewarganegaraan' => $this->faker->randomElement(['wni', 'wna']),
            'status' => $status,
            'nama_pemohon' => $this->faker->name(),
            'identitas' => $this->faker->bothify('################'),
            'jabatan' => $this->faker->jobTitle(),
            'instansi' => $this->faker->company(),
            'nomor_hp' => $this->faker->phoneNumber(),
            'tujuan' => $this->faker->sentence(10),
            'lokasi' => $this->faker->city(),
            'catatan' => $this->faker->optional()->paragraph(),
            'is_revisi_submitted' => $isRevisi,
            'zoom_link' => $status === 'dijadwalkan presentasi' ? $this->faker->url() : null,
            'jadwal_presentasi' => $status === 'dijadwalkan presentasi' ? $this->faker->dateTimeBetween('now', '+2 weeks') : null,
            'created_at' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'updated_at' => function (array $attributes) {
                return $attributes['created_at'];
            },
        ];
    }
}
