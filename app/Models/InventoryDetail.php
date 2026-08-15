<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class InventoryDetail extends Model
{
    protected $fillable = ['merk', 'spesifikasi', 'lokasi_ruangan', 'serial_number', 'garansi_sampai'];

    protected function casts(): array
    {
        return ['garansi_sampai' => 'date'];
    }

    public function asset(): MorphOne
    {
        return $this->morphOne(Asset::class, 'assetable');
    }
}
