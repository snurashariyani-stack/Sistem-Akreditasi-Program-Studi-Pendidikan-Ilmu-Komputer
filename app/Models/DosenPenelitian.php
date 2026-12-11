<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DosenPenelitian extends Model
{
    protected $table = 'dosen_penelitian';

    protected $primaryKey = 'id_dosen_penelitian';

    public $timestamps = false;

    protected $fillable = [
        'id_dosen',
        'id_penelitian',
        'peran_dosen',
    ];
}