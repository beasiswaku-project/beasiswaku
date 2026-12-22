<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Penyedia;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_landing_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('register'))
            ->assertSee(route('login'));
    }

    public function test_signed_in_users_get_a_link_to_their_own_dashboard(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('mahasiswa.dashboard'))
            ->assertDontSee(route('register'));

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('home'))
            ->assertOk()
            ->assertSee(route('admin.dashboard'));
    }

    public function test_marquee_lists_scholarship_categories(): void
    {
        Kategori::factory()->create(['nama_kategori' => 'Beasiswa Afirmasi']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Beasiswa Afirmasi');
    }

    public function test_only_open_programs_are_previewed_and_counted(): void
    {
        Program::factory()->dibuka()->create(['judul' => 'Beasiswa Terbuka', 'kuota' => 15]);
        Program::factory()->dibuka()->create(['judul' => 'Beasiswa Kedaluwarsa', 'kuota' => 40, 'tgl_buka' => today()->subMonth(), 'deadline' => today()->subDay()]);
        Program::factory()->create(['judul' => 'Beasiswa Draf', 'kuota' => 40]);
        Program::factory()->ditutup()->create(['judul' => 'Beasiswa Ditutup', 'kuota' => 40]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Beasiswa Terbuka')
            ->assertDontSeeText('Beasiswa Kedaluwarsa')
            ->assertDontSeeText('Beasiswa Draf')
            ->assertDontSeeText('Beasiswa Ditutup')
            ->assertViewHas('statistik', fn (array $statistik): bool => $statistik['program'] === 1
                && $statistik['kuota'] === 15
                && $statistik['penyedia'] === Penyedia::query()->count());
    }

    public function test_preview_shows_at_most_three_programs_closing_soonest(): void
    {
        foreach ([20, 3, 10, 30] as $hari) {
            Program::factory()->dibuka()->create(['judul' => "Tutup {$hari} hari", 'tgl_buka' => today(), 'deadline' => today()->addDays($hari)]);
        }

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeTextInOrder(['Tutup 3 hari', 'Tutup 10 hari', 'Tutup 20 hari'])
            ->assertDontSeeText('Tutup 30 hari');
    }

    public function test_empty_state_is_shown_when_no_program_is_open(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Belum ada beasiswa yang dibuka');
    }

    public function test_auth_pages_link_back_to_the_landing_page(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('href="'.route('home').'"', false);
        $this->get(route('password.request'))->assertOk()->assertSee('href="'.route('home').'"', false);
    }
}
