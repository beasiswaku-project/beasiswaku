<?php

namespace Tests\Unit\Support\Format;

use App\Support\Format\Nilai;
use PHPUnit\Framework\TestCase;

class NilaiTest extends TestCase
{
    public function test_formats_with_two_decimals_and_a_comma(): void
    {
        $this->assertSame('85,50', Nilai::format(85.5));
        $this->assertSame('100,00', Nilai::format(100));
        $this->assertSame('72,35', Nilai::format('72.346'));
    }

    public function test_formats_with_a_custom_number_of_decimals(): void
    {
        $this->assertSame('72,3', Nilai::format('72.345', 1));
        $this->assertSame('86', Nilai::format(85.6, 0));
    }

    public function test_shows_a_dash_when_there_is_no_score(): void
    {
        $this->assertSame('–', Nilai::format(null));
        $this->assertSame('–', Nilai::format(''));
        $this->assertSame('–', Nilai::format('belum dinilai'));
    }

    public function test_parses_input_back_to_a_float(): void
    {
        $this->assertSame(85.5, Nilai::keAngka('85,5'));
        $this->assertSame(85.5, Nilai::keAngka(' 85.5 '));
        $this->assertSame(90.0, Nilai::keAngka('90'));
    }

    public function test_parsing_rejects_text_that_is_not_a_number(): void
    {
        $this->assertNull(Nilai::keAngka(''));
        $this->assertNull(Nilai::keAngka('abc'));
        $this->assertNull(Nilai::keAngka('8a'));
    }
}
