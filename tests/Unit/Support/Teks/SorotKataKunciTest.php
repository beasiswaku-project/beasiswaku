<?php

namespace Tests\Unit\Support\Teks;

use App\Support\Teks\SorotKataKunci;
use PHPUnit\Framework\TestCase;

class SorotKataKunciTest extends TestCase
{
    public function test_highlights_keywords_case_insensitively(): void
    {
        $this->assertSame(
            '<mark>Beasiswa</mark> S1 dan <mark>beasiswa</mark> S2',
            SorotKataKunci::sorot('Beasiswa S1 dan beasiswa S2', 'beasiswa'),
        );
    }

    public function test_escapes_html(): void
    {
        $this->assertSame('&lt;b&gt;<em>tips</em>&lt;/b&gt;', SorotKataKunci::sorot('<b>tips</b>', 'tips', 'em'));
        $this->assertSame('tanpa kata', SorotKataKunci::sorot('tanpa kata', '  '));
    }
}
