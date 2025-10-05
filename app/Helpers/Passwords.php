<?php

namespace App\Helpers;

use Illuminate\Validation\Rules\Password;

class Passwords
{
    public static function defaultRule(): Password
    {
        return Password::min(10)
            ->mixedCase()
            ->letters()
            ->numbers()
            ->symbols()
            ->uncompromised(2);
    }
}
