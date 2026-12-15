<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Indonesian postal codes are five digits and never start with zero.
 */
class KodePos implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_scalar($value) || ! preg_match('/^[1-9]\d{4}$/', (string) $value)) {
            $fail('Kode pos harus 5 digit angka.');
        }
    }
}
