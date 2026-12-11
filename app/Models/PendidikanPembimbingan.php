<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PendidikanPembimbingan extends Model
{
    protected $table = 'pendidikan_pembimbingan';

    protected $primaryKey = 'id_pendidikan';

    public $timestamps = false;

    protected $fillable = [
        'id_dosen',
        'jenis_kegiatan',
        'nama_kegiatan',
        'peran_dosen',
        'tahun',
        'nomor_sk',
    ];
}