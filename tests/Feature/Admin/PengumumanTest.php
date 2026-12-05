<?php

namespace Tests\Feature\Admin;

use App\Models\Pengumuman;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengumumanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_publish_a_global_announcement(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pengumuman.store'), [
                'judul' => 'Pendaftaran gelombang 2 dibuka',
                'isi' => 'Silakan cek katalog beasiswa.',
                'program_id' => '',
                'tgl_terbit' => today()->toDateString(),
            ])
            ->assertRedirect(route('admin.pengumuman.index'))
            ->assertSessionHas('success');

        $pengumuman = Pengumuman::sole();
        $this->assertNull($pengumuman->program_id);
        $this->assertSame($this->admin->id, $pengumuman->user_id);
    }

    public function test_admin_can_target_a_program_and_change_it(): void
    {
        $program = Program::factory()->create();
        $pengumuman = Pengumuman::factory()->create();

        $this->actingAs($this->admin)
            ->put(route('admin.pengumuman.update', $pengumuman), [
                'judul' => 'Jadwal wawancara',
                'isi' => 'Wawancara dimulai pekan depan.',
                'program_id' => $program->id,
                'tgl_terbit' => today()->toDateString(),
            ])
            ->assertSessionHasNoErrors();

        $pengumuman->refresh();
        $this->assertSame($program->id, $pengumuman->program_id);
        $this->assertSame('Jadwal wawancara', $pengumuman->judul);
    }

    public function test_title_and_content_are_required(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.pengumuman.store'), ['judul' => '', 'isi' => '', 'tgl_terbit' => ''])
            ->assertSessionHasErrors(['judul', 'isi', 'tgl_terbit']);
    }

    public function test_admin_can_delete_an_announcement(): void
    {
        $pengumuman = Pengumuman::factory()->create();

        $this->actingAs($this->admin)->delete(route('admin.pengumuman.destroy', $pengumuman))->assertSessionHas('success');

        $this->assertModelMissing($pengumuman);
    }

    public function test_public_page_shows_only_published_global_announcements(): void
    {
        Pengumuman::factory()->create(['judul' => 'Untuk semua']);
        Pengumuman::factory()->terjadwal()->create(['judul' => 'Belum terbit']);
        Pengumuman::factory()->for(Program::factory())->create(['judul' => 'Khusus pendaftar']);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSeeText('Untuk semua')
            ->assertDontSeeText('Belum terbit')
            ->assertDontSeeText('Khusus pendaftar');
    }

    public function test_announcement_content_is_escaped(): void
    {
        Pengumuman::factory()->create(['isi' => '<script>alert(1)</script>']);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_students_cannot_manage_announcements(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.pengumuman.store'), ['judul' => 'X', 'isi' => 'Y', 'tgl_terbit' => today()->toDateString()])
            ->assertForbidden();
    }
}
