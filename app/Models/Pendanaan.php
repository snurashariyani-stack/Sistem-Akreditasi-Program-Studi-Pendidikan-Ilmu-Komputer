<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendanaan extends Model
{
    protected $table = 'pendanaan';

    protected $primaryKey = 'id_pendanaan';

    public $timestamps = false;

    protected $fillable = [
        'id_penelitian',
        'sumber_pendanaan',
        'kategori_pemberi_dana',
        'nominal',
    ];
}