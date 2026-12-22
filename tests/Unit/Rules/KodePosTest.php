<?php

namespace Tests\Unit\Rules;

use App\Rules\KodePos;

class KodePosTest extends RuleTestCase
{
    public function test_accepts_five_digits(): void
    {
        $this->assertLolos(new KodePos, '40257');
        $this->assertLolos(new KodePos, 12345);
    }

    public function test_rejects_invalid_postcode(): void
    {
        $this->assertGagal(new KodePos, '01234');
        $this->assertGagal(new KodePos, '4025');
        $this->assertGagal(new KodePos, '40257a');
    }
}
