<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    /**
     * PERBAIKAN: Tambahkan kembali relasi absensis,
     * kali ini menggunakan hasManyThrough.
     */
    public function absensis()
    {
        return $this->hasManyThrough(
            Absensi::class, // Model tujuan akhir
            User::class,    // Model perantara
            'id',           // Kunci di tabel perantara (users) yang terhubung ke tabel awal
            'user_id',      // Kunci di tabel tujuan (absensis) yang terhubung ke tabel perantara
            'user_id',      // Kunci di tabel awal (siswas)
            'id'            // Kunci lokal di tabel perantara (users)
        );
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected $fillable = ['nama', 'nis', 'user_id', 'kelas_id', 'jurusan_id', 'status', 'tahun_lulus'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class);
    }
}