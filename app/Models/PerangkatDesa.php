<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerangkatDesa extends Model
{
    protected $table = 'perangkat_desa';

    protected $fillable = [
        'nama',
        'jabatan_id',
        'foto',
        'periode_mulai',
        'periode_selesai'
    ];

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(JabatanDesa::class, 'jabatan_id');
    }
}
