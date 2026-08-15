<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssetCategory extends Model
{
    protected $fillable = ['name', 'slug', 'detail_type', 'icon'];

    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class);
    }

    public function getIconClassAttribute(): string
    {
        return match($this->slug) {
            'gedung-kantor'    => 'building-office-2',
            'rumah-dinas'      => 'home',
            'kendaraan-kantor' => 'truck',
            'inventaris-it'    => 'computer-desktop',
            default            => 'cube',
        };
    }
}
