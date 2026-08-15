<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class VehicleDetail extends Model
{
    protected $fillable = [
        'plat_nomor',
        'merk_tipe',
        'odometer_km',
        'status_kepemilikan',
        'km_service_interval',
        'last_service_km',
        'tahun_pembuatan',
        'warna',
    ];

    public function asset(): MorphOne
    {
        return $this->morphOne(Asset::class, 'assetable');
    }

    public function getKmUntilServiceAttribute(): int
    {
        return max(0, $this->last_service_km + $this->km_service_interval - $this->odometer_km);
    }
}
