<?php

namespace Tests\Unit\Rules;

use App\Rules\NomorTelepon;

class NomorTeleponTest extends RuleTestCase
{
    public function test_accepts_mobile_formats(): void
    {
        $this->assertLolos(new NomorTelepon, '081234567890');
        $this->assertLolos(new NomorTelepon, '+62 812-3456-7890');
        $this->assertLolos(new NomorTelepon, '6281234567890');
    }

    public function test_rejects_landline_and_short_numbers(): void
    {
        $this->assertGagal(new NomorTelepon, '0215551234');
        $this->assertGagal(new NomorTelepon, '0812');
        $this->assertGagal(new NomorTelepon, 81234567890);
    }
}
