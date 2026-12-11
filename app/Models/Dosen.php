<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dosen extends Model
{
    protected $table = 'dosen';

    protected $primaryKey = 'id_dosen';

    public $timestamps = false;

    protected $fillable = [
        'id_akun',
        'id_prodi',
        'nidn',
        'nama_dosen',
        'email',
        'jabatan_akademik',
    ];
}