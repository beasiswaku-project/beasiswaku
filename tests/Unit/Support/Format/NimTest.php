<?php

namespace Tests\Unit\Support\Format;

use App\Support\Format\Nim;
use PHPUnit\Framework\TestCase;

class NimTest extends TestCase
{
    public function test_normalises_spaces_and_dashes(): void
    {
        $this->assertSame('1202220012', Nim::normalisasi(' 1202-2200 12 '));
    }

    public function test_masks_middle_digits(): void
    {
        $this->assertSame('120****012', Nim::samarkan('1202220012'));
        $this->assertSame('12345', Nim::samarkan('12345'));
    }

    public function test_reads_intake_year(): void
    {
        $this->assertSame(2022, Nim::angkatan('2210511001'));
        $this->assertNull(Nim::angkatan('ABC'));
    }
}
