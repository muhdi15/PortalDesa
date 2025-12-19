<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DesaProfile extends Model
{
    protected $fillable = [
        'nama_desa',
        'kode_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'alamat',
        'sejarah',
        'visi',
        'misi',
        'logo',
        'peta_lat',
        'peta_lng'
    ];
}
