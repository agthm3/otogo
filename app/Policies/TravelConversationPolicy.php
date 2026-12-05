<?php

namespace App\Policies;

use App\Models\TravelConversation;
use App\Models\User;

class TravelConversationPolicy
{
    public function participate(User $user, TravelConversation $conversation): bool
    {
        return $conversation->involvesUser($user);
    }
}
