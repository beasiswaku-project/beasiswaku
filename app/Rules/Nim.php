<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A student number (NIM) consists of 8 to 15 digits.
 */
class Nim implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_scalar($value) || ! preg_match('/^\d{8,15}$/', (string) $value)) {
            $fail('NIM harus terdiri dari 8 sampai 15 digit angka.');
        }
    }
}
