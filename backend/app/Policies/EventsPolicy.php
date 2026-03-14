<?php

namespace App\Policies;

use App\Models\Events;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EventsPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }

    public function update(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }

    public function delete(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }
}
