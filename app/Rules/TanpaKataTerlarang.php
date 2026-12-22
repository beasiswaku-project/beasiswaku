<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Rejects text containing any of the given words (case-insensitive, whole words).
 */
class TanpaKataTerlarang implements ValidationRule
{
    /**
     * @param  list<string>  $kataTerlarang
     */
    public function __construct(private array $kataTerlarang) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $teks = is_string($value) ? $value : '';

        foreach ($this->kataTerlarang as $kata) {
            if (preg_match('/\b'.preg_quote($kata, '/').'\b/iu', $teks)) {
                $fail('Teks mengandung kata yang tidak diperbolehkan.');

                return;
            }
        }
    }
}
