<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * PERBAIKAN: Tambahkan 'role'.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'profile_photo_path',
        'display_name',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi User ke Siswa (satu-ke-satu)
    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }
    
    /**
     * PERBAIKAN: Tambahkan relasi User ke Absensi (satu-ke-banyak).
     * Ini akan sangat berguna.
     */
    public function absensis()
    {
        return $this->hasMany(Absensi::class);
    }
}