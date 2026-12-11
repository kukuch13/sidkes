<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Warga extends Model
{
    use HasFactory;

    protected $table = 'tb_warga';

    protected $primaryKey = 'id_warga';

    protected $fillable = [
        'no_kk',
        'nik',
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat_rt',
        'status_ekonomi',
        'status_perkawinan',
        'jumlah_tanggungan',
        'pekerjaan',
        'penghasilan_bulanan',
        'kepemilikan_rumah',
        'kondisi_rumah',
        'nomor_telepon',
        'catatan_dtks',
        'status_validasi',
        'sumber_data',
        'id_pengusul',
        'tanggal_pengajuan',
        'id_validator',
        'tanggal_validasi',
        'alasan_penolakan',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_pengajuan' => 'datetime',
        'tanggal_validasi' => 'datetime',
        'penghasilan_bulanan' => 'integer',
        'jumlah_tanggungan' => 'integer',
    ];

    public function usulanBantuan(): HasMany
    {
        return $this->hasMany(
            UsulanBantuan::class,
            'id_warga',
            'id_warga'
        );
    }

    public function pengusul(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'id_pengusul',
            'id_user'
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

    public function scopeDisetujui(Builder $query): Builder
    {
        return $query->where('status_validasi', 'Disetujui');
    }
}
