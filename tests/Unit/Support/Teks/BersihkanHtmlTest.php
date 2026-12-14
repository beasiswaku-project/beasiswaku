<?php

namespace Tests\Unit\Support\Teks;

use App\Support\Teks\BersihkanHtml;
use PHPUnit\Framework\TestCase;

class BersihkanHtmlTest extends TestCase
{
    public function test_strips_tags_and_decodes_entities(): void
    {
        $this->assertSame('Tips & Trik Lolos Beasiswa', BersihkanHtml::teks('<h1>Tips &amp; Trik</h1><p>Lolos <b>Beasiswa</b></p>'));
    }

    public function test_removes_scripts_and_collapses_spaces(): void
    {
        $this->assertSame('Halo dunia', BersihkanHtml::teks("<script>alert(1)</script>Halo<br>\n\n  dunia"));
    }
}
