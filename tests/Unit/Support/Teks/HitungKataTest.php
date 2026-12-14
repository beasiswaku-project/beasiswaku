<?php

namespace Tests\Unit\Support\Teks;

use App\Support\Teks\HitungKata;
use PHPUnit\Framework\TestCase;

class HitungKataTest extends TestCase
{
    public function test_counts_words(): void
    {
        $this->assertSame(0, HitungKata::kata('<p></p>'));
        $this->assertSame(3, HitungKata::kata('<p>Satu dua</p><p>tiga</p>'));
    }

    public function test_counts_characters(): void
    {
        $this->assertSame(8, HitungKata::karakter('abc defg'));
        $this->assertSame(7, HitungKata::karakter('abc defg', false));
    }
}
