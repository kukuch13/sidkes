<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengurusWilayah extends Model
{
    use HasFactory;

    protected $table = 'tb_pengurus_wilayah';

    protected $primaryKey = 'id_pengurus';

    protected $fillable = [
        'id_user',
        'jenis',
        'nomor_wilayah',
        'nama_ketua',
        'nik',
        'no_hp',
        'alamat',
        'status',
    ];

    public function getKodeWilayahAttribute(): string
    {
        return trim($this->jenis . ' ' . $this->nomor_wilayah);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_user',
            'id_user'
        );
    }
}
