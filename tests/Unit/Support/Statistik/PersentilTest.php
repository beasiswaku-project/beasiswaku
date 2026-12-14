<?php

namespace Tests\Unit\Support\Statistik;

use App\Support\Statistik\Persentil;
use PHPUnit\Framework\TestCase;

class PersentilTest extends TestCase
{
    public function test_interpolated_percentiles(): void
    {
        $data = [10, 20, 30, 40, 50];

        $this->assertSame(10.0, Persentil::hitung($data, 0));
        $this->assertSame(30.0, Persentil::hitung($data, 50));
        $this->assertSame(46.0, Persentil::hitung($data, 90));
    }

    public function test_quartiles(): void
    {
        $this->assertSame(['q1' => 20.0, 'q2' => 30.0, 'q3' => 40.0], Persentil::kuartil([10, 20, 30, 40, 50]));
    }

    public function test_rejects_invalid_percent(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        Persentil::hitung([1, 2], 120);
    }
}
