<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Accepts only academic e-mail addresses (domain ending in .ac.id).
 */
class EmailKampus implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $email = is_string($value) ? strtolower(trim($value)) : '';

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! str_ends_with($email, '.ac.id')) {
            $fail('Gunakan alamat email kampus yang berakhiran .ac.id.');
        }
    }
}
