<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Full names may contain letters, spaces, apostrophes, dots and hyphens.
 */
class NamaLengkap implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nama = is_string($value) ? trim($value) : '';

        if (mb_strlen($nama) < 3) {
            $fail('Nama lengkap minimal 3 karakter.');

            return;
        }

        if (! preg_match("/^[\p{L} .'\-]+$/u", $nama)) {
            $fail('Nama lengkap hanya boleh berisi huruf, spasi, titik, tanda petik, dan tanda hubung.');
        }
    }
}
