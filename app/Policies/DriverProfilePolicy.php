<?php

namespace App\Policies;

use App\Models\DriverProfile;
use App\Models\User;

class DriverProfilePolicy
{
    public function viewDocument(User $user, DriverProfile $profile): bool
    {
        return $profile->user_id === $user->id
            || $user->can('admin.verifications.manage');
    }
}
