<?php

namespace App\Services;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class UserService
{
    public static function getUserIdFromSession(): string
    {
        $userId = Session::get('user_id');

        if (is_string($userId) && $userId !== '') {
            return $userId;
        }

        $userId = (string) Str::uuid();
        Session::put('user_id', $userId);

        return $userId;
    }
}
