<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TravelConversation extends Model
{
    use HasFactory;

    protected $fillable = [
        'travel_departure_id',
        'passenger_user_id',
        'driver_profile_id',
        'last_message_at',
    ];

    protected $casts = [
        'last_message_at' => 'datetime',
    ];

    public function departure(): BelongsTo
    {
        return $this->belongsTo(TravelDeparture::class, 'travel_departure_id');
    }

    public function passenger(): BelongsTo
    {
        return $this->belongsTo(User::class, 'passenger_user_id');
    }

    public function driverProfile(): BelongsTo
    {
        return $this->belongsTo(DriverProfile::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(TravelMessage::class)->orderBy('created_at');
    }

    public function involvesUser(User $user): bool
    {
        return $this->passenger_user_id === $user->id
            || $this->driverProfile?->user_id === $user->id;
    }
}
