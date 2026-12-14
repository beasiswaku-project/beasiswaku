<?php

namespace Tests\Unit\Support\Teks;

use App\Support\Teks\Ringkasan;
use PHPUnit\Framework\TestCase;

class RingkasanTest extends TestCase
{
    public function test_short_text_is_unchanged(): void
    {
        $this->assertSame('Halo semua', Ringkasan::potong('<p>Halo semua</p>'));
    }

    public function test_cuts_on_word_boundary(): void
    {
        $this->assertSame(
            'Beasiswa ini terbuka untuk…',
            Ringkasan::potong('Beasiswa ini terbuka untuk seluruh mahasiswa aktif', 30),
        );
    }

    public function test_first_sentence(): void
    {
        $this->assertSame('Daftar sekarang.', Ringkasan::kalimatPertama('Daftar sekarang. Kuota terbatas!'));
    }
}
