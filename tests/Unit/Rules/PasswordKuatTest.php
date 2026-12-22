<?php

namespace Tests\Unit\Rules;

use App\Rules\PasswordKuat;

class PasswordKuatTest extends RuleTestCase
{
    public function test_accepts_strong_password(): void
    {
        $this->assertLolos(new PasswordKuat, 'Beasiswa2026');
    }

    public function test_lists_missing_requirements(): void
    {
        $pesan = $this->pesan(new PasswordKuat, 'abc');

        $this->assertCount(1, $pesan);
        $this->assertStringContainsString('minimal 8 karakter', $pesan[0]);
        $this->assertStringContainsString('huruf besar', $pesan[0]);
        $this->assertStringContainsString('angka', $pesan[0]);
        $this->assertStringNotContainsString('huruf kecil', $pesan[0]);
    }
}
