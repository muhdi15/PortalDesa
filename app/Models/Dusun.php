<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dusun extends Model
{
    protected $fillable = ['nama_dusun'];

    public function penduduk(): HasMany
    {
        return $this->hasMany(Penduduk::class);
    }
}
