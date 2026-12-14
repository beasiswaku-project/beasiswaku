<?php

namespace Tests\Unit\Support\Format;

use App\Support\Format\Rupiah;
use PHPUnit\Framework\TestCase;

class RupiahTest extends TestCase
{
    public function test_formats_with_thousand_separator(): void
    {
        $this->assertSame('Rp 1.500.000', Rupiah::format(1500000));
        $this->assertSame('750.000', Rupiah::format(750000, false));
        $this->assertSame('-Rp 2.000', Rupiah::format(-2000));
    }

    public function test_parses_formatted_text_back_to_integer(): void
    {
        $this->assertSame(1500000, Rupiah::keAngka('Rp 1.500.000'));
        $this->assertSame(2500, Rupiah::keAngka('Rp 2.500,00'));
        $this->assertSame(-2000, Rupiah::keAngka('-Rp 2.000'));
    }
}
