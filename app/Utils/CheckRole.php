<?php

namespace App\Utils;

class CheckRole
{
    public static function CheckIfSuperAdmin(): bool
    {
        $loginUser = auth()->user();

        if (!$loginUser) {
            return false;
        }

        return $loginUser->hasAnyRole(['Super Admin', 'superadmin']);
    }

    public static function CheckIfAdminOrTeknisi(): bool
    {
        $loginUser = auth()->user();

        if (!$loginUser) {
            return false;
        }

        return $loginUser->hasAnyRole(['admin', 'teknisi']);
    }
}