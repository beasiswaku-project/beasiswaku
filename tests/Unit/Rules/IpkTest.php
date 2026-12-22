<?php

namespace Tests\Unit\Rules;

use App\Rules\Ipk;

class IpkTest extends RuleTestCase
{
    public function test_accepts_valid_gpa(): void
    {
        $this->assertLolos(new Ipk, '3.75');
        $this->assertLolos(new Ipk, '3,5');
        $this->assertLolos(new Ipk, 4);
    }

    public function test_rejects_out_of_range_or_too_precise(): void
    {
        $this->assertGagal(new Ipk, '4.01');
        $this->assertGagal(new Ipk, '3.755');
        $this->assertGagal(new Ipk, 'tiga');
    }

    public function test_minimum_requirement(): void
    {
        $this->assertGagal(new Ipk(3.0), '2.99');
        $this->assertLolos(new Ipk(3.0), '3.00');
    }
}
