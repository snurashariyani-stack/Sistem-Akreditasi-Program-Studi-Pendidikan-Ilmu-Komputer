<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaan';

    protected $primaryKey = 'id_pemeriksaan';

    public $timestamps = false;

    protected $fillable = [
        'id_admin',
        'id_dosen',
        'tanggal_pemeriksaan',
        'status_pemeriksaan',
        'catatan',
    ];
}