<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AnggotaKelompok;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        AnggotaKelompok::create([
    'nama' => 'FERDINAND SYAHPUTRA SALEH',
    'nim' => '19241498'
]);

AnggotaKelompok::create([
    'nama' => 'MUHAMMAD HANAN FADHLURROHMAN',
    'nim' => '19242280'
]);

AnggotaKelompok::create([
    'nama' => 'HAEKAL GHIFARI',
    'nim' => '19242249'
]);

AnggotaKelompok::create([
    'nama' => 'MOCHAMAD RIZKY MAULANA',
    'nim' => '19241501'
]);

AnggotaKelompok::create([
    'nama' => 'MUHAMMAD GHOFAR',
    'nim' => '19241872'
]);
    }
}
