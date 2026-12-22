<?php

namespace Tests\Unit\Rules;

use App\Rules\Nik;

class NikTest extends RuleTestCase
{
    public function test_accepts_sixteen_digits_with_known_province(): void
    {
        $this->assertLolos(new Nik, '3201234567890001');
    }

    public function test_rejects_invalid_nik(): void
    {
        $this->assertGagal(new Nik, '320123456789');
        $this->assertGagal(new Nik, '0001234567890001');
        $this->assertGagal(new Nik, '99012345678900AB');
    }
}
