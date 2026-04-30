<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absensi extends Model
{
    use HasFactory;

    /**
     * PERBAIKAN: Ganti 'kelas_jurusan' dengan 'kelas' dan 'jurusan'.
     */
    protected $fillable = [
        'user_id',
        'semester_id',
        'nama',
        'status',
        // 'kelas',
        // 'jurusan',
        'lokasi',
        'nama_lokasi',
        'foto',
        'keterangan',
        'is_approved',
    ];

    /**
     * PERBAIKAN: Hapus relasi 'siswa()' yang lama karena sudah tidak akurat.
     * Kita akan selalu mengakses siswa melalui relasi 'user'.
     */

    public function semester()
    {
        return $this->belongsTo(Semester::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}