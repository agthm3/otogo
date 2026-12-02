<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartureReport extends Model
{
    use HasFactory;

    public const STATUS_OPEN = 'open';
    public const STATUS_REVIEWED = 'reviewed';
    public const STATUS_CLOSED = 'closed';

    public const CATEGORIES = [
        'wrong_info' => 'Informasi keliru (tarif/kursi/jadwal)',
        'unreachable_number' => 'Nomor WhatsApp tidak bisa dihubungi',
        'suspicious_departure' => 'Keberangkatan mencurigakan',
        'other' => 'Lainnya',
    ];

    protected $fillable = [
        'travel_departure_id',
        'reporter_user_id',
        'reporter_ip',
        'category',
        'description',
        'status',
        'resolution_notes',
        'handled_by',
        'handled_at',
    ];

    protected $casts = [
        'handled_at' => 'datetime',
    ];

    public function departure(): BelongsTo
    {
        return $this->belongsTo(TravelDeparture::class, 'travel_departure_id');
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_user_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? ucfirst($this->category);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_OPEN => 'Terbuka',
            self::STATUS_REVIEWED => 'Ditinjau',
            self::STATUS_CLOSED => 'Ditutup',
            default => ucfirst($this->status),
        };
    }
}
