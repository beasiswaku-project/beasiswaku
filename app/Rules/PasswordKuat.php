<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Requires at least 8 characters with upper case, lower case and a digit.
 */
class PasswordKuat implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $password = is_string($value) ? $value : '';

        $syarat = [
            'minimal 8 karakter' => strlen($password) >= 8,
            'huruf besar' => (bool) preg_match('/[A-Z]/', $password),
            'huruf kecil' => (bool) preg_match('/[a-z]/', $password),
            'angka' => (bool) preg_match('/\d/', $password),
        ];

        $kurang = array_keys(array_filter($syarat, fn (bool $ok) => ! $ok));

        if ($kurang !== []) {
            $fail('Kata sandi harus memiliki '.implode(', ', $kurang).'.');
        }
    }
}
