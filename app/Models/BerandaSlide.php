<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BerandaSlide extends Model
{
    use HasFactory;

    protected $table = 'tb_beranda_slides';

    protected $primaryKey = 'id_slide';

    protected $fillable = [
        'judul',
        'deskripsi',
        'gambar_path',
        'urutan',
        'aktif',
    ];

    protected $casts = [
        'urutan' => 'integer',
        'aktif' => 'boolean',
    ];

    public function scopeAktif(Builder $query): Builder
    {
        return $query
            ->where('aktif', true)
            ->orderBy('urutan')
            ->orderByDesc('id_slide');
    }

    public function scopeTerurut(Builder $query): Builder
    {
        return $query
            ->orderBy('urutan')
            ->orderByDesc('id_slide');
    }
}
