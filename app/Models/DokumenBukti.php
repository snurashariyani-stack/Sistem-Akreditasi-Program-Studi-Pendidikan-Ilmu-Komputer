<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokumenBukti extends Model
{
    protected $table = 'dokumen_bukti';

    protected $primaryKey = 'id_dokumen';

    public $timestamps = false;

    protected $fillable = [
        'id_dosen',
        'nama_dokumen',
        'jenis_dokumen',
        'file_dokumen',
        'tanggal_upload',
    ];
}