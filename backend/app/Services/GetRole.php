<?php

namespace App\Services;

class GetRole
{
    public static function getRole($role)
    {
        return match ($role) {
            1 => "Président",
            2 => "Gérant",
            3 => "Bénévole",
            default => "Utilisateur",
        };
    }

    public static function GetAllRoles() {
        return [
            "Président",
            "Gérant",
            "Bénévole"
        ];
    }
}
