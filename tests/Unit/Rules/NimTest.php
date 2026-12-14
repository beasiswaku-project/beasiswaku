<?php

namespace Tests\Unit\Rules;

use App\Rules\Nim;

class NimTest extends RuleTestCase
{
    public function test_accepts_numeric_nim(): void
    {
        $this->assertLolos(new Nim, '1202220012');
        $this->assertLolos(new Nim, 12022200);
    }

    public function test_rejects_invalid_nim(): void
    {
        $this->assertGagal(new Nim, '1234');
        $this->assertGagal(new Nim, '12022A0012');
        $this->assertGagal(new Nim, null);
    }
}
