<?php

namespace Tests\Unit\Rules;

use App\Rules\NominalBeasiswa;

class NominalBeasiswaTest extends RuleTestCase
{
    public function test_accepts_valid_amount(): void
    {
        $this->assertLolos(new NominalBeasiswa, 2_500_000);
        $this->assertLolos(new NominalBeasiswa, '100000');
    }

    public function test_rejects_invalid_amount(): void
    {
        $this->assertGagal(new NominalBeasiswa, 50_000);
        $this->assertGagal(new NominalBeasiswa, 150_500);
        $this->assertGagal(new NominalBeasiswa, '12.5');
        $this->assertGagal(new NominalBeasiswa(100_000, 5_000_000), 6_000_000);
    }
}
