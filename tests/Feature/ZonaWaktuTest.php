<?php

namespace Tests\Feature;

use App\Models\Artikel;
use App\Models\LogAktivitas;
use App\Models\Pengumuman;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * BUG-UAT-01 (BEAS-40): dates and times follow WIB, not UTC.
 */
class ZonaWaktuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // 02.30 WIB on 20 December is still 19 December in UTC.
        $this->travelTo(Carbon::parse('2026-12-19 19:30:00', 'UTC'));
    }

    public function test_the_application_uses_western_indonesia_time(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));
        $this->assertSame('2026-12-20', today()->toDateString());
    }

    public function test_an_announcement_dated_today_is_visible_before_seven_in_the_morning(): void
    {
        Pengumuman::factory()->create(['judul' => 'Terbit hari ini', 'tgl_terbit' => '2026-12-20']);
        Pengumuman::factory()->create(['judul' => 'Terbit besok', 'tgl_terbit' => '2026-12-21']);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSeeText('Terbit hari ini')
            ->assertDontSeeText('Terbit besok');
    }

    public function test_an_article_dated_today_is_visible_before_seven_in_the_morning(): void
    {
        Artikel::factory()->create(['judul' => 'Artikel hari ini', 'tgl_terbit' => '2026-12-20']);
        Artikel::factory()->create(['judul' => 'Artikel besok', 'tgl_terbit' => '2026-12-21']);

        $this->get(route('artikel.index'))
            ->assertOk()
            ->assertSeeText('Artikel hari ini')
            ->assertDontSeeText('Artikel besok');
    }

    public function test_the_activity_log_shows_local_time(): void
    {
        $admin = User::factory()->admin()->create();
        $mahasiswa = User::factory()->create();
        LogAktivitas::catat($admin, 'akun.nonaktif', $mahasiswa);

        $this->actingAs($admin)
            ->get(route('admin.log-aktivitas.index'))
            ->assertOk()
            ->assertSeeText('20 Des 2026, 02:30');
    }
}
