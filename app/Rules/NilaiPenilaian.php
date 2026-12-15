<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A component score on a 0–100 scale with at most two decimals. A comma is
 * accepted as the decimal separator.
 */
class NilaiPenilaian implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $teks = is_int($value) || is_float($value) || is_string($value)
            ? str_replace(',', '.', trim((string) $value))
            : '';

        if (! preg_match('/^\d{1,3}(\.\d{1,2})?$/', $teks) || (float) $teks > 100) {
            $fail('Nilai harus berupa angka 0 sampai 100 dengan maksimal dua angka desimal.');
        }
    }
}
