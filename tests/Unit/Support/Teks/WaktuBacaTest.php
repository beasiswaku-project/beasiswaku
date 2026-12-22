<?php

namespace Tests\Unit\Support\Teks;

use App\Support\Teks\WaktuBaca;
use PHPUnit\Framework\TestCase;

class WaktuBacaTest extends TestCase
{
    public function test_minimum_one_minute(): void
    {
        $this->assertSame(1, WaktuBaca::menit('Pendek saja'));
    }

    public function test_rounds_up(): void
    {
        $teks = str_repeat('kata ', 450);

        $this->assertSame(3, WaktuBaca::menit($teks));
        $this->assertSame('3 menit baca', WaktuBaca::label($teks));
        $this->assertSame(5, WaktuBaca::menit($teks, 100));
    }
}
