<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Luaran extends Model
{
    protected $table = 'luaran';

    protected $primaryKey = 'id_luaran';

    public $timestamps = false;

    protected $fillable = [
        'id_penelitian',
        'jenis_luaran',
        'judul_luaran',
        'tahun',
    ];
}