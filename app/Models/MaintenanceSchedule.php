<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceSchedule extends Model
{
    protected $fillable = [
        'asset_id',
        'schedule_type',
        'interval_months',
        'interval_km',
        'next_service_date',
        'next_service_km',
        'last_serviced_at',
        'is_active',
        'early_warning_days',
        'notified_at',
        'notes',
    ];

    protected static function booted(): void
    {
        // Isolate maintenance schedules to the user's cabang
        static::addGlobalScope('cabang', function (\Illuminate\Database\Eloquent\Builder $builder) {
            if (auth()->check() && auth()->user()->cabang) {
                $builder->whereHas('asset', function ($q) {
                    $q->withoutGlobalScope('cabang')->where('cabang', auth()->user()->cabang);
                });
            }
        });
    }

    protected function casts(): array
    {
        return [
            'next_service_date' => 'date',
            'last_serviced_at'  => 'datetime',
            'notified_at'       => 'datetime',
            'is_active'         => 'boolean',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function isDue(): bool
    {
        if ($this->schedule_type === 'time_based' && $this->next_service_date) {
            return Carbon::today()->gte($this->next_service_date);
        }
        if ($this->schedule_type === 'distance_based' && $this->asset?->assetable) {
            return $this->asset->assetable->odometer_km >= $this->next_service_km;
        }
        return false;
    }

    public function isWarningDue(): bool
    {
        $days = $this->early_warning_days ?? config('taspen.maintenance_warning_days', 7);
        if ($this->schedule_type === 'time_based' && $this->next_service_date) {
            return Carbon::today()->gte($this->next_service_date->subDays($days));
        }
        if ($this->schedule_type === 'distance_based' && $this->asset?->assetable) {
            $buffer = config('taspen.vehicle_warning_km', 500);
            return $this->asset->assetable->odometer_km >= ($this->next_service_km - $buffer);
        }
        return false;
    }

    public function recalculateNext(Carbon $servedAt, ?int $currentKm = null): void
    {
        $this->last_serviced_at = $servedAt;
        $this->notified_at = null;

        if ($this->schedule_type === 'time_based') {
            $this->next_service_date = $servedAt->copy()->addMonths($this->interval_months);
        } elseif ($this->schedule_type === 'distance_based' && $currentKm !== null) {
            $this->next_service_km = $currentKm + $this->interval_km;
        }

        $this->save();
    }
}
