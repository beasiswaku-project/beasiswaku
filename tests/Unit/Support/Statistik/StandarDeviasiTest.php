<?php

namespace Tests\Unit\Support\Statistik;

use App\Support\Statistik\StandarDeviasi;
use PHPUnit\Framework\TestCase;

class StandarDeviasiTest extends TestCase
{
    public function test_population_and_sample(): void
    {
        $data = [2, 4, 4, 4, 5, 5, 7, 9];

        $this->assertEqualsWithDelta(2.0, StandarDeviasi::populasi($data), 0.0001);
        $this->assertEqualsWithDelta(2.1381, StandarDeviasi::sampel($data), 0.0001);
    }

    public function test_small_sets(): void
    {
        $this->assertSame(0.0, StandarDeviasi::populasi([]));
        $this->assertSame(0.0, StandarDeviasi::sampel([5]));
    }
}
