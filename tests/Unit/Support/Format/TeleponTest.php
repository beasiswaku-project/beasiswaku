<?php

namespace Tests\Unit\Support\Format;

use App\Support\Format\Telepon;
use PHPUnit\Framework\TestCase;

class TeleponTest extends TestCase
{
    public function test_normalises_various_prefixes(): void
    {
        $this->assertSame('+6281234567890', Telepon::normalisasi('0812-3456-7890'));
        $this->assertSame('+6281234567890', Telepon::normalisasi('+62 812 3456 7890'));
        $this->assertSame('+6281234567890', Telepon::normalisasi('6281234567890'));
    }

    public function test_rejects_non_mobile_numbers(): void
    {
        $this->assertNull(Telepon::normalisasi('021-555-1234'));
        $this->assertNull(Telepon::normalisasi('0812'));
    }

    public function test_display_and_whatsapp_link(): void
    {
        $this->assertSame('0812-3456-7890', Telepon::tampil('+6281234567890'));
        $this->assertSame('https://wa.me/6281234567890', Telepon::tautanWhatsapp('081234567890'));
    }
}
