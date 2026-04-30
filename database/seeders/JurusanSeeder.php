<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    public function run(): void
    {
        Jurusan::create(['nama' => 'Rekayasa Perangkat Lunak', 'singkatan' => 'RPL']);
        Jurusan::create(['nama' => 'Teknik Komputer dan Jaringan', 'singkatan' => 'TKJ']);
        Jurusan::create(['nama' => 'Multimedia', 'singkatan' => 'MM']);
    }
}