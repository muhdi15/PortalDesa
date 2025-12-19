<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LayananPersyaratan extends Model
{
    protected $table = 'layanan_persyaratan';
    public $timestamps = false;

    protected $fillable = [
        'layanan_id',
        'persyaratan'
    ];

    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class);
    }
}
