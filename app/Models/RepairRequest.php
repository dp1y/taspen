<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RepairRequest extends Model
{
    protected $fillable = [
        'request_code',
        'asset_id',
        'requested_by',
        'approved_by',
        'status',
        'priority',
        'type',
        'description',
        'estimated_cost',
        'requires_approval',
        'rejection_reason',
        'approved_at',
    ];

    protected static function booted(): void
    {
        // Isolate repair requests to the user's cabang by checking the related asset's cabang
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
            'estimated_cost'    => 'decimal:2',
            'requires_approval' => 'boolean',
            'approved_at'       => 'datetime',
        ];
    }

    // Status helpers
    public function isSubmitted(): bool  { return $this->status === 'Diajukan'; }
    public function isInProgress(): bool { return $this->status === 'Diproses'; }
    public function isCompleted(): bool  { return $this->status === 'Selesai'; }
    public function isRejected(): bool   { return $this->status === 'Ditolak'; }

    public function canTransitionTo(string $newStatus): bool
    {
        return match($this->status) {
            'Diajukan' => in_array($newStatus, ['Diproses', 'Ditolak']),
            'Diproses' => $newStatus === 'Selesai',
            default    => false,
        };
    }

    public function statusBadgeClass(): string
    {
        return match($this->status) {
            'Diajukan' => 'badge-blue',
            'Diproses' => 'badge-yellow',
            'Selesai'  => 'badge-green',
            'Ditolak'  => 'badge-red',
            default    => 'badge-neutral',
        };
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function logs(): HasMany
    {
        return $this->hasMany(RepairLog::class);
    }

    public static function generateCode(): string
    {
        $prefix = 'REQ-' . date('Ym') . '-';
        $last = static::where('request_code', 'like', $prefix . '%')->orderByDesc('id')->value('request_code');
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;
        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
