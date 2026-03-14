<?php

use Illuminate\Support\Facades\Broadcast;


Broadcast::channel('users.registration', function ($user) {
    return in_array($user->role, [1, 2]);
});

Broadcast::channel('user.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});
