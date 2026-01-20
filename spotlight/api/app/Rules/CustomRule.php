<?php

namespace App\Rules;

use App\Rules\ValidationRules\Password;
use App\Rules\ValidationRules\Username;

class CustomRule
{

    public static function username()
    {
        return new Username();
    }

    public static function password()
    {
        return new Password();
    }
}
