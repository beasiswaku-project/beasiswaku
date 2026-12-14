<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Indonesian national identity number: 16 digits starting with a valid
 * province code (11–94).
 */
class Nik implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $nik = is_scalar($value) ? (string) $value : '';

        if (! preg_match('/^\d{16}$/', $nik)) {
            $fail('NIK harus terdiri dari 16 digit angka.');

            return;
        }

        $provinsi = (int) substr($nik, 0, 2);

        if ($provinsi < 11 || $provinsi > 94) {
            $fail('Kode provinsi pada NIK tidak dikenali.');
        }
    }
}
