<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Limits the number of words in an essay answer.
 */
class JumlahKata implements ValidationRule
{
    public function __construct(private int $minimal = 0, private ?int $maksimal = null) {}

    public static function hitung(string $teks): int
    {
        $teks = trim(strip_tags($teks));

        return $teks === '' ? 0 : count(preg_split('/\s+/u', $teks));
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $jumlah = self::hitung(is_string($value) ? $value : '');

        if ($jumlah < $this->minimal) {
            $fail("Tulisan minimal {$this->minimal} kata (saat ini {$jumlah} kata).");
        } elseif ($this->maksimal !== null && $jumlah > $this->maksimal) {
            $fail("Tulisan maksimal {$this->maksimal} kata (saat ini {$jumlah} kata).");
        }
    }
}
