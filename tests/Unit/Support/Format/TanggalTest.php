<?php

namespace Tests\Unit\Support\Format;

use App\Support\Format\Tanggal;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

class TanggalTest extends TestCase
{
    public function test_formats_date_in_indonesian(): void
    {
        $this->assertSame('14 Desember 2026', Tanggal::indonesia('2026-12-14'));
        $this->assertSame('Senin, 14 Desember 2026', Tanggal::indonesia('2026-12-14', true));
    }

    public function test_formats_date_with_time(): void
    {
        $tanggal = new DateTimeImmutable('2026-08-17 09:05');

        $this->assertSame('17 Agustus 2026 pukul 09.05', Tanggal::denganJam($tanggal));
    }

    public function test_month_name_lookup(): void
    {
        $this->assertSame('Mei', Tanggal::namaBulan(5));

        $this->expectException(\InvalidArgumentException::class);
        Tanggal::namaBulan(13);
    }
}
