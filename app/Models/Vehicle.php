<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Vehicle extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SUSPENDED = 'suspended';

    protected $fillable = [
        'driver_profile_id',
        'brand_model',
        'plate_number',
        'passenger_capacity',
        'color',
        'photo_path',
        'status',
        'rejection_reason',
        'suspension_reason',
        'verified_by',
        'verified_at',
        'suspended_by',
        'suspended_at',
    ];

    protected $casts = [
        'passenger_capacity' => 'integer',
        'verified_at' => 'datetime',
        'suspended_at' => 'datetime',
    ];

    public function driverProfile(): BelongsTo
    {
        return $this->belongsTo(DriverProfile::class);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(TravelDeparture::class);
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->photo_path);
    }

    public function displayLabel(): string
    {
        return $this->color
            ? "{$this->brand_model} ({$this->color})"
            : $this->brand_model;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Menunggu Verifikasi',
            self::STATUS_APPROVED => 'Disetujui',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_SUSPENDED => 'Ditangguhkan',
            default => ucfirst($this->status),
        };
    }
}
