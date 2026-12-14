<?php

namespace Tests\Unit\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use PHPUnit\Framework\TestCase;

abstract class RuleTestCase extends TestCase
{
    /**
     * Runs the rule and returns the failure messages (empty when valid).
     *
     * @return list<string>
     */
    protected function pesan(ValidationRule $rule, mixed $value): array
    {
        $pesan = [];
        $rule->validate('field', $value, function (string $teks) use (&$pesan) {
            $pesan[] = $teks;
        });

        return $pesan;
    }

    protected function assertLolos(ValidationRule $rule, mixed $value): void
    {
        $this->assertSame([], $this->pesan($rule, $value), 'Nilai '.var_export($value, true).' seharusnya lolos.');
    }

    protected function assertGagal(ValidationRule $rule, mixed $value): void
    {
        $this->assertNotSame([], $this->pesan($rule, $value), 'Nilai '.var_export($value, true).' seharusnya gagal.');
    }
}
