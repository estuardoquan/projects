<?php

namespace App\Rules\ValidationRules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Username implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        /**
         * Attribute can not start with a period.
         */
        if (preg_match('/^[\.]/s', $value)) {
            $fail('The user:attribute can not start with a period');
        }

        /**
         * Attribute can not end with a period.
         */
        if (preg_match('/[\.]$/s', $value)) {
            $fail('The user:attribute can not end with a period');
        }

        /**
         * Attribute can only contain letters, numbers, underscore and periods.
         */
        if (!preg_match('/^[a-zA-Z0-9\.\_]+$/', $value)) {
            $fail('The user:attribute can only contain lowercase letters, numbers, underscore and periods');
        }
    }
}
