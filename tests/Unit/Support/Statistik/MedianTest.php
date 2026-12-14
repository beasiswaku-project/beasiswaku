<?php

namespace Tests\Unit\Support\Statistik;

use App\Support\Statistik\Median;
use PHPUnit\Framework\TestCase;

class MedianTest extends TestCase
{
    public function test_odd_and_even_counts(): void
    {
        $this->assertSame(3.0, Median::hitung([5, 1, 3]));
        $this->assertSame(2.5, Median::hitung([4, 1, 3, 2]));
    }

    public function test_empty_set(): void
    {
        $this->assertSame(0.0, Median::hitung([]));
    }
}
