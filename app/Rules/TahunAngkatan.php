<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * The intake year must be within the last few years and not in the future.
 */
class TahunAngkatan implements ValidationRule
{
    private int $tahunSekarang;

    public function __construct(private int $rentang = 7, ?int $tahunSekarang = null)
    {
        $this->tahunSekarang = $tahunSekarang ?? (int) date('Y');
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $minimal = $this->tahunSekarang - $this->rentang;

        if (! is_numeric($value) || (int) $value != $value || $value < $minimal || $value > $this->tahunSekarang) {
            $fail("Tahun angkatan harus antara {$minimal} dan {$this->tahunSekarang}.");
        }
    }
}
