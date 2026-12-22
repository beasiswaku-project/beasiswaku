<?php

namespace Tests\Feature\Mahasiswa;

use App\Enums\StatusModerasi;
use App\Models\Penerima;
use App\Models\Testimoni;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimoniTest extends TestCase
{
    use RefreshDatabase;

    private const string ISI = 'Beasiswa ini membantu saya membayar kos dan fokus kuliah sampai lulus.';

    private Penerima $penerima;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->penerima = Penerima::factory()->create();
        $this->user = $this->penerima->pendaftaran->mahasiswa->user;
    }

    public function test_recipient_can_write_a_testimonial_that_waits_for_moderation(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.testimoni.store'), ['penerima_id' => $this->penerima->id, 'isi' => self::ISI])
            ->assertRedirect(route('mahasiswa.testimoni.index'))
            ->assertSessionHas('success');

        $testimoni = Testimoni::sole();
        $this->assertSame($this->penerima->id, $testimoni->penerima_id);
        $this->assertSame(StatusModerasi::Menunggu, $testimoni->status_moderasi);
    }

    public function test_a_testimonial_must_be_long_enough_and_written_once(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.testimoni.store'), ['penerima_id' => $this->penerima->id, 'isi' => 'Bagus.'])
            ->assertSessionHasErrors('isi');

        Testimoni::factory()->for($this->penerima)->create();

        $this->actingAs($this->user)
            ->post(route('mahasiswa.testimoni.store'), ['penerima_id' => $this->penerima->id, 'isi' => self::ISI])
            ->assertSessionHasErrors('penerima_id');
    }

    public function test_non_recipients_cannot_write_testimonials(): void
    {
        $lain = Penerima::factory()->create();
        $dicabut = Penerima::factory()->dicabut()->create();

        $this->actingAs($this->user)
            ->post(route('mahasiswa.testimoni.store'), ['penerima_id' => $lain->id, 'isi' => self::ISI])
            ->assertSessionHasErrors('penerima_id');

        $this->actingAs($dicabut->pendaftaran->mahasiswa->user)
            ->post(route('mahasiswa.testimoni.store'), ['penerima_id' => $dicabut->id, 'isi' => self::ISI])
            ->assertSessionHasErrors('penerima_id');

        $this->assertDatabaseCount('testimoni', 0);
    }

    public function test_editing_sends_the_testimonial_back_to_moderation(): void
    {
        $testimoni = Testimoni::factory()->for($this->penerima)->disetujui()->create();

        $this->actingAs($this->user)
            ->put(route('mahasiswa.testimoni.update', $testimoni), ['isi' => self::ISI])
            ->assertSessionHasNoErrors();

        $testimoni->refresh();
        $this->assertSame(self::ISI, $testimoni->isi);
        $this->assertSame(StatusModerasi::Menunggu, $testimoni->status_moderasi);
    }

    public function test_owner_can_delete_but_others_cannot_touch_it(): void
    {
        $testimoni = Testimoni::factory()->for($this->penerima)->create();
        $orangLain = Penerima::factory()->create()->pendaftaran->mahasiswa->user;

        $this->actingAs($orangLain)->put(route('mahasiswa.testimoni.update', $testimoni), ['isi' => self::ISI])->assertForbidden();
        $this->actingAs($orangLain)->delete(route('mahasiswa.testimoni.destroy', $testimoni))->assertForbidden();

        $this->actingAs($this->user)->delete(route('mahasiswa.testimoni.destroy', $testimoni))->assertSessionHas('success');
        $this->assertModelMissing($testimoni);
    }

    public function test_recipient_sees_the_testimonial_form(): void
    {
        $this->actingAs($this->user)
            ->get(route('mahasiswa.testimoni.index'))
            ->assertOk()
            ->assertSeeText($this->penerima->pendaftaran->program->judul)
            ->assertSeeText('Kirim testimoni');
    }
}
