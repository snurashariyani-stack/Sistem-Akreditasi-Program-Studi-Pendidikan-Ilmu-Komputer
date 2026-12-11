<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Narasumber extends Model
{
    protected $table = 'narasumber';

    protected $primaryKey = 'id_narasumber';

    public $timestamps = false;

    protected $fillable = [
        'id_dosen',
        'nama_kegiatan',
        'penyelenggara',
        'waktu',
        'topik',
        'bukti_kegiatan',
    ];
}