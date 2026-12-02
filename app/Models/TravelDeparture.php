<?php

namespace App\Models;

use App\Services\DepartureService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TravelDeparture extends Model
{
    use HasFactory;

    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_NGETEM = 'ngetem';
    public const STATUS_DEPARTED = 'departed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED = 'expired';

    public const SCHEDULE_FIXED = 'fixed';
    public const SCHEDULE_WAITING = 'waiting';

    public const ACTIVE_STATUSES = [
        self::STATUS_SCHEDULED,
        self::STATUS_NGETEM,
    ];

    public const TERMINAL_STATUSES = [
        self::STATUS_DEPARTED,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED,
        self::STATUS_EXPIRED,
    ];

    protected $fillable = [
        'public_id',
        'driver_profile_id',
        'vehicle_id',
        'origin_region_id',
        'destination_region_id',
        'boarding_point_id',
        'driver_display_name',
        'vehicle_snapshot',
        'vehicle_photo_path',
        'boarding_name',
        'boarding_landmark',
        'boarding_latitude',
        'boarding_longitude',
        'dropoff_area',
        'offers_pickup',
        'pickup_area',
        'pickup_notes',
        'departure_date',
        'schedule_mode',
        'departure_time',
        'estimated_departure_time',
        'accepting_until',
        'price_per_seat',
        'total_seats',
        'available_seats',
        'status',
        'is_hidden',
        'moderation_reason',
        'moderated_by',
        'moderated_at',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'accepting_until' => 'datetime',
        'moderated_at' => 'datetime',
        'offers_pickup' => 'boolean',
        'is_hidden' => 'boolean',
        'boarding_latitude' => 'float',
        'boarding_longitude' => 'float',
        'price_per_seat' => 'integer',
        'total_seats' => 'integer',
        'available_seats' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $departure) {
            if (empty($departure->public_id)) {
                $departure->public_id = self::generatePublicId();
            }
        });
    }

    public static function generatePublicId(): string
    {
        do {
            $id = Str::lower(Str::random(10));
        } while (self::where('public_id', $id)->exists());

        return $id;
    }

    public function getRouteKeyName(): string
    {
        return 'public_id';
    }

    public function driverProfile(): BelongsTo
    {
        return $this->belongsTo(DriverProfile::class);
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function originRegion(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'origin_region_id');
    }

    public function destinationRegion(): BelongsTo
    {
        return $this->belongsTo(Region::class, 'destination_region_id');
    }

    public function viaRegions(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(Region::class, 'departure_via_regions')
            ->withPivot('stop_order')
            ->orderBy('departure_via_regions.stop_order');
    }

    public function boardingPoint(): BelongsTo
    {
        return $this->belongsTo(BoardingPoint::class);
    }

    public function moderator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'moderated_by');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(DepartureReport::class);
    }

    public function scopePubliclySearchable(Builder $query): Builder
    {
        return $query
            ->where('is_hidden', false)
            ->whereIn('status', self::ACTIVE_STATUSES)
            ->where('available_seats', '>', 0)
            ->where('accepting_until', '>', now())
            ->whereHas('driverProfile', fn (Builder $q) => $q->where('status', DriverProfile::STATUS_APPROVED))
            ->whereHas('vehicle', fn (Builder $q) => $q->where('status', Vehicle::STATUS_APPROVED));
    }

    public function isExpired(): bool
    {
        if ($this->status === self::STATUS_EXPIRED) {
            return true;
        }

        return in_array($this->status, self::ACTIVE_STATUSES, true)
            && $this->accepting_until !== null
            && $this->accepting_until->lte(now());
    }

    public function isTerminal(): bool
    {
        return in_array($this->status, self::TERMINAL_STATUSES, true);
    }

    public function isAcceptingPassengers(): bool
    {
        if ($this->is_hidden || $this->isTerminal() || $this->isExpired() || $this->available_seats <= 0) {
            return false;
        }

        if (! $this->driverProfile?->isApproved() || ! $this->vehicle?->isApproved()) {
            return false;
        }

        return true;
    }

    public function effectiveStatus(): string
    {
        if ($this->is_hidden) {
            return 'hidden';
        }

        if ($this->status === self::STATUS_CANCELLED) {
            return self::STATUS_CANCELLED;
        }

        if ($this->status === self::STATUS_DEPARTED) {
            return self::STATUS_DEPARTED;
        }

        if ($this->status === self::STATUS_COMPLETED) {
            return self::STATUS_COMPLETED;
        }

        if ($this->isExpired()) {
            return self::STATUS_EXPIRED;
        }

        if ($this->available_seats <= 0) {
            return 'full';
        }

        return $this->status;
    }

    public function publicStatusLabel(): string
    {
        return match ($this->effectiveStatus()) {
            self::STATUS_NGETEM => 'Sedang ngetem',
            self::STATUS_SCHEDULED => 'Dijadwalkan',
            'full' => 'Penuh',
            self::STATUS_DEPARTED => 'Sudah berangkat',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            'hidden' => 'Tidak tersedia',
            default => ucfirst($this->status),
        };
    }

    public function formattedPrice(): string
    {
        return 'Rp' . number_format($this->price_per_seat, 0, ',', '.');
    }

    public function vehiclePhotoUrl(): ?string
    {
        if (! $this->vehicle_photo_path) {
            return null;
        }

        return Storage::disk('public')->url($this->vehicle_photo_path);
    }

    public function whatsappUrl(int $seats = 1): string
    {
        $seats = max(1, min($seats, max(1, $this->available_seats)));
        $phone = DepartureService::normalizeWhatsappNumber($this->driverProfile?->whatsapp_number ?? '');
        $origin = $this->originRegion?->name ?? '-';
        $destination = $this->destinationRegion?->name ?? '-';
        $date = $this->departure_date?->translatedFormat('d M Y') ?? '-';

        $message = "Halo Pak/Bang {$this->driver_display_name}, saya lihat info travel di Otogo:\n"
            . "Rute: {$origin} - {$destination}\n"
            . "Tanggal: {$date}\n"
            . "Titik naik: {$this->boarding_name}\n"
            . "Saya ingin pesan {$seats} kursi. Apakah masih tersedia?";

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);
    }

    public function googleMapsDirectionsUrl(): string
    {
        return 'https://www.google.com/maps/dir/?api=1&destination=' . $this->boarding_latitude . ',' . $this->boarding_longitude;
    }
}
