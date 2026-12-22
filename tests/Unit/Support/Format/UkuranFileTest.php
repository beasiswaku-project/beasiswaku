<?php

namespace Tests\Unit\Support\Format;

use App\Support\Format\UkuranFile;
use PHPUnit\Framework\TestCase;

class UkuranFileTest extends TestCase
{
    public function test_formats_sizes(): void
    {
        $this->assertSame('512 B', UkuranFile::format(512));
        $this->assertSame('1 KB', UkuranFile::format(1024));
        $this->assertSame('1,5 MB', UkuranFile::format(1572864));
        $this->assertSame('2 GB', UkuranFile::format(2 * 1024 ** 3));
    }

    public function test_checks_upload_limit(): void
    {
        $this->assertTrue(UkuranFile::melebihi(3 * 1024 * 1024, 2048));
        $this->assertFalse(UkuranFile::melebihi(1024 * 1024, 2048));
    }
}
