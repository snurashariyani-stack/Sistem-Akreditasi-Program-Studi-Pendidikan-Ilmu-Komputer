<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kompetensi extends Model
{
    protected $table = 'kompetensi';

    protected $primaryKey = 'id_kompetensi';

    public $timestamps = false;

    protected $fillable = [
        'id_dosen',
        'nama_kompetensi',
        'nama_sertifikasi',
        'lembaga_penerbit',
        'tanggal_berlaku',
    ];
}