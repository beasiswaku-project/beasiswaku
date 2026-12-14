<?php

namespace Tests\Unit\Support\Format;

use App\Support\Format\Persen;
use PHPUnit\Framework\TestCase;

class PersenTest extends TestCase
{
    public function test_formats_percentage(): void
    {
        $this->assertSame('85,5%', Persen::format(85.5));
        $this->assertSame('33%', Persen::format(33.333, 0));
    }

    public function test_ratio_handles_zero_total(): void
    {
        $this->assertSame('25,0%', Persen::dariRasio(1, 4));
        $this->assertSame(0.0, Persen::hitung(5, 0));
    }
}
