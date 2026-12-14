<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A GPA between 0.00 and 4.00 with at most two decimals.
 */
class Ipk implements ValidationRule
{
    public function __construct(private float $minimal = 0.0) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $teks = is_scalar($value) ? str_replace(',', '.', (string) $value) : '';

        if (! preg_match('/^\d(\.\d{1,2})?$/', $teks) || (float) $teks > 4) {
            $fail('IPK harus berupa angka 0,00 sampai 4,00.');

            return;
        }

        if ((float) $teks < $this->minimal) {
            $fail('IPK minimal untuk program ini adalah '.number_format($this->minimal, 2, ',', '.').'.');
        }
    }
}
