<?php

namespace App\Services;
use App\Models\User;

class UserService
{
    public static function getData(int $id) : array {

        $user = User::findOrFail($id);

        return [
            "id" => $user->id,
            "name" => $user->name,
            "lastname" => $user->lastname,
            "email" => $user->email,
            "role" => GetRole::getRole($user->role),
            "isAdmin" => ($user->role === 1 || $user->role === 2),
            "phone" => $user->phone,
            "created_at" => $user->created_at,
            "updated_at" => $user->updated_at,
            "verfied_at" => $user->verfied_at,
            "validate" => $user->validate,
            "tasks" => $user->tasks
        ];
    }
}
