<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAndSiswaSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Akun Admin
        $admin = User::create([
            'name' => 'Chx-Admin',
            'email' => 'chx123@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'profile_photo_path' => 'images/avatars/avatar1.png',
        ]);
        // Buatkan profil siswa untuk admin juga (opsional, tapi bagus untuk konsistensi)
        $admin->siswa()->create(['nama' => $admin->name]);

        // 2. Buat Beberapa Akun Siswa
        $siswa1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'profile_photo_path' => 'images/avatars/avatar2.png',
        ]);
        // Buatkan profil siswa dan langsung lengkapi datanya
        $siswa1->siswa()->create([
            'nama' => $siswa1->name,
            'nis' => '1001',
            'kelas_id' => 1, // Asumsi ID 1 adalah kelas "X"
            'jurusan_id' => 1, // Asumsi ID 1 adalah jurusan "RPL"
        ]);

        $siswa2 = User::create([
            'name' => 'Ani Yudhoyono',
            'email' => 'ani@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'profile_photo_path' => 'images/avatars/avatar3.png',
        ]);
        $siswa2->siswa()->create([
            'nama' => $siswa2->name,
            'nis' => '1002',
            'kelas_id' => 2, // Asumsi ID 2 adalah kelas "XI"
            'jurusan_id' => 2, // Asumsi ID 2 adalah jurusan "TKJ"
        ]);
    }
}