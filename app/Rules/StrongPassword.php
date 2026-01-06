<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $messages = [];

        if (strlen($value) < 8) {
            $messages[] = 'at least 8 characters';
        }

        if (!preg_match('/[a-z]/', $value)) {
            $messages[] = 'one lowercase letter';
        }

        if (!preg_match('/[A-Z]/', $value)) {
            $messages[] = 'one uppercase letter';
        }

        if (!preg_match('/[0-9]/', $value)) {
            $messages[] = 'one number';
        }

        if (!preg_match('/[@$!%*?&#]/', $value)) {
            $messages[] = 'one special character';
        }

        if (!empty($messages)) {
            $fail('The password must contain ' . implode(', ', $messages) . '.');
        }
    }
}
