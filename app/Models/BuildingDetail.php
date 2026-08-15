<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class BuildingDetail extends Model
{
    protected $fillable = ['alamat', 'luas_m2', 'status_kepemilikan', 'tahun_bangunan', 'keterangan'];

    public function asset(): MorphOne
    {
        return $this->morphOne(Asset::class, 'assetable');
    }
}
