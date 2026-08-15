<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RepairLog extends Model
{
    protected $fillable = [
        'repair_request_id',
        'vendor_name',
        'service_date',
        'actual_cost',
        'invoice_path',
        'mechanic_notes',
        'odometer_after_service',
        'logged_by',
    ];

    protected static function booted(): void
    {
        // Isolate repair logs to the user's cabang
        static::addGlobalScope('cabang', function (\Illuminate\Database\Eloquent\Builder $builder) {
            if (auth()->check() && auth()->user()->cabang) {
                $builder->whereHas('repairRequest.asset', function ($q) {
                    $q->withoutGlobalScope('cabang')->where('cabang', auth()->user()->cabang);
                });
            }
        });
    }

    protected function casts(): array
    {
        return [
            'service_date'  => 'date',
            'actual_cost'   => 'decimal:2',
        ];
    }

    public function repairRequest(): BelongsTo
    {
        return $this->belongsTo(RepairRequest::class);
    }

    public function logger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'logged_by');
    }
}
