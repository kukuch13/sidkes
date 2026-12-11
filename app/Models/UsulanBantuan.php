<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UsulanBantuan extends Model
{
    use HasFactory;

    protected $table = 'tb_usulan_bantuan';

    protected $primaryKey = 'id_usulan';

    protected $fillable = [
        'id_warga',
        'id_bantuan',
        'tanggal_usulan',
        'pengusul_rt',
        'keterangan',
        'status',
        'alasan_penolakan',
        'tanggal_validasi',
        'tanggal_penyaluran',
        'id_validator',
    ];

    protected $casts = [
        'tanggal_usulan' => 'date',
        'tanggal_validasi' => 'datetime',
        'tanggal_penyaluran' => 'datetime',
    ];

    public function warga(): BelongsTo
    {
        return $this->belongsTo(
            Warga::class,
            'id_warga',
            'id_warga'
        );
    }

    public function bantuan(): BelongsTo
    {
        return $this->belongsTo(
            ProgramBantuan::class,
            'id_bantuan',
            'id_bantuan'
        );
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_validator',
            'id_user'
        );
    }
}
