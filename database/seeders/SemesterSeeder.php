<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class SemesterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Tentukan tahun saat ini
        $currentYear = Carbon::now()->year;
        $nextYear = $currentYear + 1;

        // Cek apakah tabel sudah berisi data untuk menghindari duplikasi
        if (DB::table('semesters')->count() == 0) {
            DB::table('semesters')->insert([
                [
                    'nama' => "Ganjil {$currentYear}/{$nextYear}",
                    'tanggal_mulai' => Carbon::create($currentYear, 7, 1),
                    'tanggal_selesai' => Carbon::create($currentYear, 12, 31),
                    'is_active' => true, // Set salah satu sebagai default aktif
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'nama' => "Genap {$nextYear}/{$nextYear}",
                    'tanggal_mulai' => Carbon::create($nextYear, 1, 1),
                    'tanggal_selesai' => Carbon::create($nextYear, 6, 30),
                    'is_active' => false,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            ]);
        }
    }
}