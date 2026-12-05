<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DriverProfile extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_SUSPENDED = 'suspended';

    protected $fillable = [
        'user_id',
        'display_name',
        'whatsapp_number',
        'photo_path',
        'bio',
        'status',
        'rejection_reason',
        'suspension_reason',
        'verification_document_path',
        'verified_by',
        'verified_at',
        'suspended_by',
        'suspended_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
        'suspended_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function suspender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'suspended_by');
    }

    public function vehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class);
    }

    public function approvedVehicles(): HasMany
    {
        return $this->hasMany(Vehicle::class)->where('status', Vehicle::STATUS_APPROVED);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(TravelDeparture::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(DriverReview::class)->latest();
    }

    public function photoUrl(): ?string
    {
        if (! $this->photo_path) {
            return null;
        }

        return \Illuminate\Support\Facades\Storage::disk('public')->url($this->photo_path);
    }

    public function averageRating(): ?float
    {
        $avg = $this->reviews()->avg('rating');
        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function reviewsCount(): int
    {
        return $this->reviews()->count();
    }

    public static function censorName(?string $name): string
    {
        if (! $name) {
            return 'P***';
        }

        $parts = preg_split('/\s+/', trim($name)) ?: [];

        return collect($parts)->map(function (string $part) {
            $len = mb_strlen($part);
            if ($len <= 1) {
                return '*';
            }
            if ($len === 2) {
                return mb_substr($part, 0, 1) . '*';
            }

            return mb_substr($part, 0, 2) . str_repeat('*', $len - 2);
        })->implode(' ');
    }

    public function isApproved(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }

    public function isSuspended(): bool
    {
        return $this->status === self::STATUS_SUSPENDED;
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
