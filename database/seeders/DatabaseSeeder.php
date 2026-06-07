<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            JenisKegiatanSeeder::class,
            PersyaratanSeeder::class,
            SettingSeeder::class,
        ]);

        User::factory()->create([
            'email' => 'admin@admin.com',
            'password' => bcrypt('password'),
        ]);
    }
}
