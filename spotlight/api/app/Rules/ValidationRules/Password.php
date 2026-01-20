<?php

namespace App\Rules\ValidationRules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class Password implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/[A-Z]/s', $value)) {
            $fail('The :attribute must contain at least one uppercase letter');
        }

        if (!preg_match('/[0-9]/s', $value)) {
            $fail('The :attribute must contain at least one number');
        }

        if (preg_match('/^[a-zA-Z0-9]+$/s', $value)) {
            $fail('The :attribute must contain at least one special character');
        }
    }
}
