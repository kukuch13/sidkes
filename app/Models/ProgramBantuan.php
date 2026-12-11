<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgramBantuan extends Model
{
    use HasFactory;

    protected $table = 'tb_bantuan';
    protected $primaryKey = 'id_bantuan';

    protected $fillable = [
        'nama_program',
        'sumber_dana',
        'periode_tahun',
        'kuota',
        'terisi',
        'status'
    ];
}
