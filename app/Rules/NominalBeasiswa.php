<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Scholarship amounts are whole rupiah, multiples of 1.000 and at least 100.000.
 */
class NominalBeasiswa implements ValidationRule
{
    public function __construct(private int $minimal = 100_000, private ?int $maksimal = null) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_numeric($value) || (int) $value != $value) {
            $fail('Nominal harus berupa bilangan bulat.');

            return;
        }

        $nominal = (int) $value;

        if ($nominal < $this->minimal) {
            $fail('Nominal minimal Rp '.number_format($this->minimal, 0, ',', '.').'.');
        } elseif ($this->maksimal !== null && $nominal > $this->maksimal) {
            $fail('Nominal maksimal Rp '.number_format($this->maksimal, 0, ',', '.').'.');
        } elseif ($nominal % 1000 !== 0) {
            $fail('Nominal harus kelipatan Rp 1.000.');
        }
    }
}
