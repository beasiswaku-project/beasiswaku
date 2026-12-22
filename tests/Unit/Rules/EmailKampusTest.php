<?php

namespace Tests\Unit\Rules;

use App\Rules\EmailKampus;

class EmailKampusTest extends RuleTestCase
{
    public function test_accepts_academic_email(): void
    {
        $this->assertLolos(new EmailKampus, 'mahasiswa@student.telkomuniversity.ac.id');
        $this->assertLolos(new EmailKampus, 'DOSEN@UI.AC.ID');
    }

    public function test_rejects_other_domains(): void
    {
        $this->assertGagal(new EmailKampus, 'budi@gmail.com');
        $this->assertGagal(new EmailKampus, 'bukan-email.ac.id');
    }
}
