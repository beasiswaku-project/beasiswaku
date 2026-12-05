<?php

namespace Tests\Feature;

use App\Models\Kategori;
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
}
