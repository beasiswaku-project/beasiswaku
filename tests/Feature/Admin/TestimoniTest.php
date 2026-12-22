<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusModerasi;
use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimoniTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_approve_or_reject_a_testimonial(): void
    {
        $testimoni = Testimoni::factory()->create();

        $this->actingAs($this->admin)
            ->patch(route('admin.testimoni.moderasi', $testimoni), ['status_moderasi' => 'disetujui'])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatusModerasi::Disetujui, $testimoni->refresh()->status_moderasi);

        $this->actingAs($this->admin)
            ->patch(route('admin.testimoni.moderasi', $testimoni), ['status_moderasi' => 'ditolak'])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatusModerasi::Ditolak, $testimoni->refresh()->status_moderasi);
    }

    public function test_admin_can_delete_a_testimonial(): void
    {
        $testimoni = Testimoni::factory()->create();

        $this->actingAs($this->admin)->delete(route('admin.testimoni.destroy', $testimoni))->assertSessionHas('success');

        $this->assertModelMissing($testimoni);
    }

    public function test_admin_sees_testimonials_waiting_for_moderation(): void
    {
        Testimoni::factory()->create(['isi' => 'Cerita yang menunggu moderasi admin.']);

        $this->actingAs($this->admin)
            ->get(route('admin.testimoni.index'))
            ->assertOk()
            ->assertSeeText('Cerita yang menunggu moderasi admin.')
            ->assertSeeText('Setujui');
    }

    public function test_only_approved_testimonials_are_public_and_scripts_are_escaped(): void
    {
        Testimoni::factory()->disetujui()->create(['isi' => 'Terima kasih <script>alert(1)</script>']);
        Testimoni::factory()->create(['isi' => 'Belum dimoderasi sama sekali.']);

        $this->get(route('testimoni.index'))
            ->assertOk()
            ->assertSeeText('Terima kasih')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSeeText('Belum dimoderasi sama sekali.');
    }

    public function test_students_cannot_moderate(): void
    {
        $testimoni = Testimoni::factory()->create();

        $this->actingAs($testimoni->penerima->pendaftaran->mahasiswa->user)
            ->patch(route('admin.testimoni.moderasi', $testimoni), ['status_moderasi' => 'disetujui'])
            ->assertForbidden();
    }
}
