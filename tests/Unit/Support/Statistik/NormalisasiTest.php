<?php

namespace Tests\Unit\Support\Statistik;

use App\Support\Statistik\Normalisasi;
use PHPUnit\Framework\TestCase;

class NormalisasiTest extends TestCase
{
    public function test_min_max_keeps_keys(): void
    {
        $this->assertSame(
            ['a' => 0.0, 'b' => 50.0, 'c' => 100.0],
            Normalisasi::minMax(['a' => 10, 'b' => 20, 'c' => 30]),
        );
        $this->assertSame([1.0, 1.0], Normalisasi::minMax([7, 7], 1));
    }

    public function test_z_score(): void
    {
        $this->assertSame([-1.0, 1.0], Normalisasi::zSkor([2, 4]));
        $this->assertSame([0.0, 0.0], Normalisasi::zSkor([3, 3]));
    }
}
