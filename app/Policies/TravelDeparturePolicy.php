<?php

namespace App\Policies;

use App\Models\TravelDeparture;
use App\Models\User;

class TravelDeparturePolicy
{
    public function manage(User $user, TravelDeparture $departure): bool
    {
        return $departure->driverProfile?->user_id === $user->id;
    }

    public function moderate(User $user, TravelDeparture $departure): bool
    {
        return $user->can('admin.departures.moderate');
    }
}
