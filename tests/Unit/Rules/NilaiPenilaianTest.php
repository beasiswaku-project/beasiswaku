<?php

namespace Tests\Unit\Rules;

use App\Rules\NilaiPenilaian;

class NilaiPenilaianTest extends RuleTestCase
{
    public function test_accepts_scores_within_range(): void
    {
        $this->assertLolos(new NilaiPenilaian, '0');
        $this->assertLolos(new NilaiPenilaian, '85');
        $this->assertLolos(new NilaiPenilaian, '100');
        $this->assertLolos(new NilaiPenilaian, 90);
        $this->assertLolos(new NilaiPenilaian, 72.5);
    }

    public function test_accepts_comma_as_decimal_separator(): void
    {
        $this->assertLolos(new NilaiPenilaian, '87,25');
        $this->assertLolos(new NilaiPenilaian, '100,00');
    }

    public function test_rejects_scores_out_of_range(): void
    {
        $this->assertGagal(new NilaiPenilaian, '100.01');
        $this->assertGagal(new NilaiPenilaian, '101');
        $this->assertGagal(new NilaiPenilaian, '-1');
    }

    public function test_rejects_more_than_two_decimals(): void
    {
        $this->assertGagal(new NilaiPenilaian, '85.123');
    }

    public function test_rejects_non_numeric_values(): void
    {
        $this->assertGagal(new NilaiPenilaian, '');
        $this->assertGagal(new NilaiPenilaian, 'delapan puluh');
        $this->assertGagal(new NilaiPenilaian, '8a');
        $this->assertGagal(new NilaiPenilaian, null);
        $this->assertGagal(new NilaiPenilaian, true);
        $this->assertGagal(new NilaiPenilaian, [85]);
    }
}
