<?php

namespace Tests\Unit\Rules;

use App\Rules\TahunAngkatan;

class TahunAngkatanTest extends RuleTestCase
{
    public function test_accepts_year_within_range(): void
    {
        $rule = new TahunAngkatan(7, 2026);

        $this->assertLolos($rule, 2026);
        $this->assertLolos($rule, '2019');
    }

    public function test_rejects_future_or_too_old_year(): void
    {
        $rule = new TahunAngkatan(7, 2026);

        $this->assertGagal($rule, 2027);
        $this->assertGagal($rule, 2018);
        $this->assertGagal($rule, '2022.5');
    }
}
