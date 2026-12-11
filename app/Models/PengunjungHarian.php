<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengunjungHarian extends Model
{
    use HasFactory;

    protected $table = 'tb_pengunjung_harian';

    protected $primaryKey = 'id_pengunjung';

    protected $fillable = [
        'tanggal',
        'jumlah',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'integer',
    ];
}
