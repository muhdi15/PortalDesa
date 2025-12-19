<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JabatanDesa extends Model
{
    protected $table = 'jabatan_desa';

    protected $fillable = ['nama_jabatan'];

    public function perangkat(): HasMany
    {
        return $this->hasMany(PerangkatDesa::class, 'jabatan_id');
    }
}
