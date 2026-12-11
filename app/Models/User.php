<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // Arahkan ke tabel custom kita
    protected $table = 'tb_users'; 
    protected $primaryKey = 'id_user';

    protected $fillable = [
        'username',
        'nama_lengkap',
        'foto_path',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    public function pengurus(): HasOne
    {
        return $this->hasOne(
            PengurusWilayah::class,
            'id_user',
            'id_user'
        );
    }

    public function getNamaTampilanAttribute(): string
    {
        return $this->nama_lengkap ?: ($this->username ?: 'Pengguna');
    }
}
