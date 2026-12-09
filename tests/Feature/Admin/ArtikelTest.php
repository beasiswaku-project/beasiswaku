<?php

namespace Tests\Feature\Admin;

use App\Models\Artikel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtikelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
    }

    public function test_admin_can_write_an_article(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.artikel.store'), [
                'judul' => 'Cara menyiapkan SKTM',
                'isi' => 'Datangi kantor kelurahan dengan membawa KK.',
                'kategori' => 'Dokumen',
                'tgl_terbit' => today()->toDateString(),
            ])
            ->assertRedirect(route('admin.artikel.index'))
            ->assertSessionHas('success');

        $artikel = Artikel::sole();
        $this->assertSame('Dokumen', $artikel->kategori);
        $this->assertSame($this->admin->id, $artikel->user_id);
    }

    public function test_admin_can_change_and_delete_an_article(): void
    {
        $artikel = Artikel::factory()->create();

        $this->actingAs($this->admin)
            ->put(route('admin.artikel.update', $artikel), ['judul' => 'Judul baru', 'isi' => 'Isi baru', 'kategori' => '', 'tgl_terbit' => today()->toDateString()])
            ->assertSessionHasNoErrors();

        $this->assertSame('Judul baru', $artikel->refresh()->judul);
        $this->assertNull($artikel->kategori);

        $this->actingAs($this->admin)->delete(route('admin.artikel.destroy', $artikel))->assertSessionHas('success');
        $this->assertModelMissing($artikel);
    }

    public function test_title_and_content_are_required(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.artikel.store'), ['judul' => '', 'isi' => '', 'tgl_terbit' => today()->toDateString()])
            ->assertSessionHasErrors(['judul', 'isi']);
    }

    public function test_admin_sees_scheduled_articles_too(): void
    {
        Artikel::factory()->terjadwal()->create(['judul' => 'Segera terbit']);

        $this->actingAs($this->admin)
            ->get(route('admin.artikel.index'))
            ->assertOk()
            ->assertSeeText('Segera terbit')
            ->assertSeeText('Terjadwal');
    }

    public function test_anyone_can_search_published_articles(): void
    {
        Artikel::factory()->create(['judul' => 'Tips wawancara beasiswa', 'kategori' => 'Wawancara']);
        Artikel::factory()->create(['judul' => 'Menyusun esai', 'kategori' => 'Pendaftaran']);
        Artikel::factory()->terjadwal()->create(['judul' => 'Tips rahasia wawancara']);

        $this->get(route('artikel.index', ['q' => 'wawancara']))
            ->assertOk()
            ->assertSeeText('Tips wawancara beasiswa')
            ->assertDontSeeText('Menyusun esai')
            ->assertDontSeeText('Tips rahasia wawancara');

        $this->get(route('artikel.index', ['kategori' => 'Pendaftaran']))
            ->assertSeeText('Menyusun esai')
            ->assertDontSeeText('Tips wawancara beasiswa');
    }

    public function test_anyone_can_read_a_published_article_but_not_a_scheduled_one(): void
    {
        $terbit = Artikel::factory()->create(['isi' => 'Isi lengkap artikel.']);
        $terjadwal = Artikel::factory()->terjadwal()->create();

        $this->get(route('artikel.show', $terbit))->assertOk()->assertSeeText('Isi lengkap artikel.');
        $this->get(route('artikel.show', $terjadwal))->assertNotFound();
    }

    public function test_students_cannot_manage_articles(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('admin.artikel.store'), ['judul' => 'X', 'isi' => 'Y', 'tgl_terbit' => today()->toDateString()])
            ->assertForbidden();
    }
}
