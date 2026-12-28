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

    public static function CheckIfAdmin(): bool
    {
        $loginUser = auth()->user();

        if (!$loginUser) {
            return false;
        }

        return $loginUser->hasAnyRole(['admin', 'Admin']);
    }

    public static function CheckIfTeknisi(): bool
    {
        $loginUser = auth()->user();

        if (!$loginUser) {
            return false;
        }

        return $loginUser->hasAnyRole(['teknisi', 'Teknisi']);
    }

    public static function CheckIfAdminOrTeknisi(): bool
    {
        return self::CheckIfAdmin() || self::CheckIfTeknisi();
    }
}