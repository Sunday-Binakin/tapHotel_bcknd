<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumber implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!preg_match('/^\+?[1-9]\d{1,14}$/', $value)) {
            $fail($attribute, 'The phone number must be a valid international format.');
        }
    }
}
