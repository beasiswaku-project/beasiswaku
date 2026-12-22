<?php

namespace Tests\Unit\Rules;

use App\Rules\TanpaKataTerlarang;

class TanpaKataTerlarangTest extends RuleTestCase
{
    public function test_detects_forbidden_words_case_insensitively(): void
    {
        $rule = new TanpaKataTerlarang(['bodoh', 'judi']);

        $this->assertGagal($rule, 'Programnya BODOH sekali');
        $this->assertGagal($rule, 'iklan judi online');
    }

    public function test_only_matches_whole_words(): void
    {
        $rule = new TanpaKataTerlarang(['judi']);

        $this->assertLolos($rule, 'Saya mengikuti studi lanjut');
        $this->assertLolos($rule, 'Beasiswa ini sangat membantu');
    }
}
