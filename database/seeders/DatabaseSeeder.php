<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            // Jalankan ini dulu untuk mengisi data master
            KelasSeeder::class,
            JurusanSeeder::class,
            SettingSeeder::class,
            SemesterSeeder::class,
            UserAndSiswaSeeder::class,
        ]);
    }
}
