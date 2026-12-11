<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenelitianPkm extends Model
{
    protected $table = 'penelitian_pkm';

    protected $primaryKey = 'id_penelitian';

    public $timestamps = false;

    protected $fillable = [
        'nama_kegiatan',
        'jenis_kegiatan',
        'tahun',
        'deskripsi',
    ];
}