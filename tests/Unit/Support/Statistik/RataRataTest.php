<?php

namespace Tests\Unit\Support\Statistik;

use App\Support\Statistik\RataRata;
use PHPUnit\Framework\TestCase;

class RataRataTest extends TestCase
{
    public function test_arithmetic_mean(): void
    {
        $this->assertSame(0.0, RataRata::hitung([]));
        $this->assertSame(3.0, RataRata::hitung([1, 2, 3, 4, 5]));
    }

    public function test_weighted_mean(): void
    {
        $this->assertEqualsWithDelta(81.0, RataRata::berbobot([80, 90, 70], [50, 30, 20]), 0.0001);
        $this->assertSame(0.0, RataRata::berbobot([80], [0]));
    }

    public function test_weighted_mean_requires_matching_lengths(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        RataRata::berbobot([1, 2], [1]);
    }
}
