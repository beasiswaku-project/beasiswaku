<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts Indonesian mobile numbers written as 08xx, 628xx or +628xx.
 * Spaces and dashes are ignored.
 */
class NomorTelepon implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nomor = is_string($value) ? preg_replace('/[\s\-]/', '', $value) : '';

        if (! preg_match('/^(\+62|62|0)8\d{8,11}$/', (string) $nomor)) {
            $fail('Nomor telepon harus berupa nomor ponsel Indonesia yang valid.');
        }
    }
}
