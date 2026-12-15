<?php

namespace Tests\Unit\Enums;

use App\Enums\NamaTahap;
use PHPUnit\Framework\TestCase;

class NamaTahapTest extends TestCase
{
    public function test_default_order_follows_the_selection_flow(): void
    {
        $urutan = array_map(fn (NamaTahap $tahap): int => $tahap->urutanBawaan(), NamaTahap::cases());

        $this->assertSame([1, 2, 3], $urutan);
        $this->assertSame(1, NamaTahap::Administrasi->urutanBawaan());
        $this->assertSame(3, NamaTahap::Penetapan->urutanBawaan());
    }

    public function test_every_stage_has_a_unique_label(): void
    {
        $label = array_map(fn (NamaTahap $tahap): string => $tahap->label(), NamaTahap::cases());

        foreach ($label as $teks) {
            $this->assertNotSame('', $teks);
        }

        $this->assertCount(count(NamaTahap::cases()), array_unique($label));
    }

    public function test_every_stage_has_a_unique_description(): void
    {
        $deskripsi = array_map(fn (NamaTahap $tahap): string => $tahap->deskripsi(), NamaTahap::cases());

        foreach ($deskripsi as $teks) {
            $this->assertNotSame('', $teks);
        }

        $this->assertCount(count(NamaTahap::cases()), array_unique($deskripsi));
    }

    public function test_is_created_from_the_stored_value(): void
    {
        $this->assertSame(NamaTahap::Administrasi, NamaTahap::from('administrasi'));
        $this->assertSame(NamaTahap::Wawancara, NamaTahap::from('wawancara'));
        $this->assertSame(NamaTahap::Penetapan, NamaTahap::from('penetapan'));
        $this->assertNull(NamaTahap::tryFrom('pengumuman'));
    }
}
