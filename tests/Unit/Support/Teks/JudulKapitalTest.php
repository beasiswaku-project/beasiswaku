<?php

namespace Tests\Unit\Support\Teks;

use App\Support\Teks\JudulKapital;
use PHPUnit\Framework\TestCase;

class JudulKapitalTest extends TestCase
{
    public function test_keeps_small_words_lower_case(): void
    {
        $this->assertSame(
            'Tips Menulis Esai untuk Beasiswa dan Wawancara',
            JudulKapital::ubah('TIPS menulis esai UNTUK beasiswa dan wawancara'),
        );
    }

    public function test_first_word_always_capitalised(): void
    {
        $this->assertSame('Dari Desa ke Kampus', JudulKapital::ubah('dari desa ke kampus'));
    }
}
