<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Vehicle::class => \App\Policies\VehiclePolicy::class,
        \App\Models\TravelDeparture::class => \App\Policies\TravelDeparturePolicy::class,
        \App\Models\DriverProfile::class => \App\Policies\DriverProfilePolicy::class,
        \App\Models\TravelBooking::class => \App\Policies\TravelBookingPolicy::class,
        \App\Models\TravelConversation::class => \App\Policies\TravelConversationPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}
