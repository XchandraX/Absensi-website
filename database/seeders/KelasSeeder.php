<?php

namespace Database\Seeders;

use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        Kelas::create(['nama' => 'X']);
        Kelas::create(['nama' => 'XI']);
        Kelas::create(['nama' => 'XII']);
    }
}