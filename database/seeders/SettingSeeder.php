<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Setting::updateOrCreate(
            ['key' => 'batas_jam_telat'],
            ['value' => '07:00:00']
        );
        \App\Models\Setting::updateOrCreate(['key' => 'total_hari_efektif'], ['value' => '40']);
        \App\Models\Setting::updateOrCreate(['key' => 'batas_izin'], ['value' => '3']);
        \App\Models\Setting::updateOrCreate(['key' => 'batas_sakit'], ['value' => '5']);

    }
}
