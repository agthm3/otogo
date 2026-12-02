<?php

namespace App\Policies;

use App\Models\TravelBooking;
use App\Models\User;

class TravelBookingPolicy
{
    public function view(User $user, TravelBooking $booking): bool
    {
        return $booking->passenger_user_id === $user->id
            || $booking->departure?->driverProfile?->user_id === $user->id;
    }

    public function cancel(User $user, TravelBooking $booking): bool
    {
        return $booking->passenger_user_id === $user->id;
    }

    public function manageAsDriver(User $user, TravelBooking $booking): bool
    {
        return $booking->departure?->driverProfile?->user_id === $user->id;
    }
}
