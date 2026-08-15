<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class ResidenceDetail extends Model
{
    protected $fillable = ['alamat', 'luas_m2', 'penghuni', 'jabatan_penghuni', 'tanggal_mulai_huni'];

    protected function casts(): array
    {
        return ['tanggal_mulai_huni' => 'date'];
    }

    public function asset(): MorphOne
    {
        return $this->morphOne(Asset::class, 'assetable');
    }
}
