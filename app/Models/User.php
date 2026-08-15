<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'nip',
        'jabatan',
        'cabang',
        'email',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Role helpers ──────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isKepala(): bool
    {
        return $this->role === 'kepala_cabang';
    }

    public function isKaryawan(): bool
    {
        return $this->role === 'karyawan';
    }

    /** Admin OR Kepala (management roles) */
    public function isManagement(): bool
    {
        return in_array($this->role, ['admin', 'kepala_cabang']);
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function repairRequests()
    {
        return $this->hasMany(RepairRequest::class, 'requested_by');
    }

    public function approvedRequests()
    {
        return $this->hasMany(RepairRequest::class, 'approved_by');
    }
}
