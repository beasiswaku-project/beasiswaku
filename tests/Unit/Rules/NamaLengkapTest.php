<?php

namespace Tests\Unit\Rules;

use App\Rules\NamaLengkap;

class NamaLengkapTest extends RuleTestCase
{
    public function test_accepts_common_names(): void
    {
        $this->assertLolos(new NamaLengkap, 'Siti Nurhaliza');
        $this->assertLolos(new NamaLengkap, "Ni Made Dwi O'Neil");
        $this->assertLolos(new NamaLengkap, 'R.A. Kartini-Putri');
    }

    public function test_rejects_short_names_and_digits(): void
    {
        $this->assertGagal(new NamaLengkap, 'Al');
        $this->assertGagal(new NamaLengkap, 'Budi123');
        $this->assertGagal(new NamaLengkap, 'Budi <script>');
    }
}
