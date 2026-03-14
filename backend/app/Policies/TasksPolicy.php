<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TasksPolicy
{
    public function create(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }

    public function assignOther(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }

    public function unassignOther(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }

    public function delete(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }

    public function update(User $user): bool
    {
        return $user->role === 1 || $user->role === 2;
    }
}
