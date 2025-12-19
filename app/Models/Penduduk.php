<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penduduk extends Model
{
    protected $table = 'penduduk';

    protected $fillable = [
        'nik',
        'nama',
        'dusun_id',
        'jk',
        'tanggal_lahir',
        'pendidikan',
        'pekerjaan'
    ];

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(Dusun::class);
    }
}
