<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class TravelBooking extends Model
{
    use HasFactory;

    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_COMPLETED = 'completed';

    public const PAYMENT_UNPAID = 'unpaid';
    public const PAYMENT_PAID = 'paid';

    protected $fillable = [
        'booking_code',
        'ticket_code',
        'travel_departure_id',
        'passenger_user_id',
        'seats_count',
        'total_price',
        'pickup_notes',
        'status',
        'payment_status',
        'paid_at',
        'cancelled_at',
    ];

    protected $casts = [
        'seats_count' => 'integer',
        'total_price' => 'integer',
        'paid_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $booking) {
            if (empty($booking->booking_code)) {
                $booking->booking_code = 'TRV-' . strtoupper(Str::random(6));
            }
            if (empty($booking->ticket_code)) {
                $booking->ticket_code = 'TKT-' . strtoupper(Str::random(8));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'booking_code';
    }

    public function departure(): BelongsTo
    {
        return $this->belongsTo(TravelDeparture::class, 'travel_departure_id');
    }

    public function passenger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'passenger_user_id');
    }

    public function review(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(DriverReview::class, 'travel_booking_id');
    }

    public function formattedTotal(): string
    {
        return 'Rp' . number_format($this->total_price, 0, ',', '.');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'Terkonfirmasi',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_COMPLETED => 'Selesai',
            default => ucfirst($this->status),
        };
    }

    public function paymentStatusLabel(): string
    {
        return $this->payment_status === self::PAYMENT_PAID ? 'Lunas' : 'Bayar di Tempat / Belum Lunas';
    }
}
