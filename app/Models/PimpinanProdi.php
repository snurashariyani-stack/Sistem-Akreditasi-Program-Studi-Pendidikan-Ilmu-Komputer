<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PimpinanProdi extends Model
{
    protected $table = 'pimpinan_prodi';

    protected $primaryKey = 'id_pimpinan';

    public $timestamps = false;

    protected $fillable = [
        'id_akun',
        'id_prodi',
        'nama_pimpinan',
        'periode_jabatan',
    ];
}