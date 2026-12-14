<?php

namespace Tests\Unit\Support\Statistik;

use App\Support\Statistik\Modus;
use PHPUnit\Framework\TestCase;

class ModusTest extends TestCase
{
    public function test_single_and_multiple_modes(): void
    {
        $this->assertSame([3], Modus::hitung([1, 3, 3, 2]));
        $this->assertSame([1, 2], Modus::hitung([1, 1, 2, 2, 3]));
    }

    public function test_no_mode_when_all_unique(): void
    {
        $this->assertSame([], Modus::hitung([1, 2, 3]));
        $this->assertSame([], Modus::hitung([]));
    }
}
