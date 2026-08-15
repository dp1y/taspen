<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'asset_code',
        'asset_category_id',
        'cabang',
        'name',
        'purchase_date',
        'purchase_price',
        'condition_status',
        'assetable_type',
        'assetable_id',
        'notes',
        'created_by',
    ];

    protected static function booted(): void
    {
        // Global scope to isolate assets by cabang
        static::addGlobalScope('cabang', function (\Illuminate\Database\Eloquent\Builder $builder) {
            if (auth()->check() && auth()->user()->cabang) {
                $builder->where('assets.cabang', auth()->user()->cabang);
            }
        });

        // Automatically assign user's cabang when creating an asset
        static::creating(function ($asset) {
            if (auth()->check() && auth()->user()->cabang && empty($asset->cabang)) {
                $asset->cabang = auth()->user()->cabang;
            }
        });
    }

    protected function casts(): array
    {
        return [
            'purchase_date'  => 'date',
            'purchase_price' => 'decimal:2',
        ];
    }

    // Polymorphic relation to detail tables
    public function assetable(): MorphTo
    {
        return $this->morphTo();
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'asset_category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function maintenanceSchedules(): HasMany
    {
        return $this->hasMany(MaintenanceSchedule::class);
    }

    public function repairRequests(): HasMany
    {
        return $this->hasMany(RepairRequest::class);
    }

    public function activeSchedule()
    {
        return $this->maintenanceSchedules()->where('is_active', true)->first();
    }

    public function conditionBadgeClass(): string
    {
        return match($this->condition_status) {
            'Baik'         => 'badge-success',
            'Rusak Ringan' => 'badge-warning',
            'Rusak Berat'  => 'badge-danger',
            'Tidak Aktif'  => 'badge-neutral',
            default        => 'badge-neutral',
        };
    }

    // Generate next asset code for a category
    public static function generateCode(string $prefix): string
    {
        $last = static::withTrashed()
            ->where('asset_code', 'like', $prefix . '-%')
            ->orderByDesc('id')
            ->value('asset_code');

        $next = $last ? ((int) substr($last, strlen($prefix) + 1)) + 1 : 1;
        return $prefix . '-' . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
