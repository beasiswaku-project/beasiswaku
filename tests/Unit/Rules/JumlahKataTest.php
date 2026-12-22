<?php

namespace Tests\Unit\Rules;

use App\Rules\JumlahKata;

class JumlahKataTest extends RuleTestCase
{
    public function test_counts_words_ignoring_html(): void
    {
        $this->assertSame(0, JumlahKata::hitung('   '));
        $this->assertSame(4, JumlahKata::hitung('<p>Saya ingin  kuliah</p> lagi'));
    }

    public function test_enforces_limits(): void
    {
        $rule = new JumlahKata(3, 5);

        $this->assertLolos($rule, 'satu dua tiga');
        $this->assertGagal($rule, 'satu dua');
        $this->assertGagal($rule, 'satu dua tiga empat lima enam');
    }
}
