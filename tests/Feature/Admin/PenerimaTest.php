<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusPendaftaran;
use App\Enums\StatusPenerima;
use App\Models\LogAktivitas;
use App\Models\Pendaftaran;
use App\Models\Penerima;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenerimaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Program $program;

    private Pendaftaran $pertama;

    private Pendaftaran $kedua;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->program = Program::factory()->create(['kuota' => 1]);
        $this->pertama = Pendaftaran::factory()->for($this->program)->dikirim()->create(['peringkat' => 1, 'nilai_akhir' => 80]);
        $this->kedua = Pendaftaran::factory()->for($this->program)->dikirim()->create(['peringkat' => 2, 'nilai_akhir' => 70]);
    }

    public function test_admin_can_choose_the_top_ranked_applicant(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $this->pertama->id])
            ->assertRedirect(route('admin.program.peringkat', $this->program))
            ->assertSessionHas('success');

        $penerima = Penerima::sole();
        $this->assertSame($this->pertama->id, $penerima->pendaftaran_id);
        $this->assertSame(StatusPenerima::Aktif, $penerima->status);
        $this->assertTrue($penerima->tgl_penetapan->isToday());
        $this->assertSame(StatusPendaftaran::Diterima, $this->pertama->refresh()->status);
        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'penerima.tetapkan', 'entitas_id' => $penerima->id]);
    }

    public function test_skipping_a_better_ranked_applicant_requires_a_reason(): void
    {
        $this->program->update(['kuota' => 5]);

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $this->kedua->id])
            ->assertSessionHasErrors('alasan_penetapan');

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $this->kedua->id, 'alasan_penetapan' => 'Peringkat 1 mengundurkan diri.'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Peringkat 1 mengundurkan diri.', Penerima::sole()->alasan_penetapan);
        $this->assertTrue(LogAktivitas::sole()->data_baru['di_luar_urutan']);
    }

    public function test_going_over_the_quota_requires_confirmation(): void
    {
        Penerima::factory()->for($this->pertama)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $this->kedua->id])
            ->assertSessionHasErrors('konfirmasi_kuota');

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $this->kedua->id, 'konfirmasi_kuota' => '1'])
            ->assertSessionHasNoErrors();

        $this->assertSame(2, $this->program->penerima()->count());
    }

    public function test_unranked_or_already_chosen_applicants_cannot_be_chosen(): void
    {
        $tanpaPeringkat = Pendaftaran::factory()->for($this->program)->dikirim()->create();
        Penerima::factory()->for($this->pertama)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $tanpaPeringkat->id])
            ->assertSessionHasErrors('pendaftaran_id');

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $this->pertama->id])
            ->assertSessionHasErrors('pendaftaran_id');
    }

    public function test_ranking_page_offers_choosing_recipients(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.program.peringkat', $this->program))
            ->assertOk()
            ->assertSeeText('0 dari kuota 1 penerima')
            ->assertSeeText('Tetapkan');
    }

    public function test_admin_sees_recipients(): void
    {
        $penerima = Penerima::factory()->for($this->pertama)->create(['alasan_penetapan' => 'Kebutuhan mendesak']);

        $this->actingAs($this->admin)
            ->get(route('admin.penerima.index'))
            ->assertOk()
            ->assertSeeText($this->pertama->mahasiswa->user->nama);

        $this->actingAs($this->admin)
            ->get(route('admin.penerima.show', $penerima))
            ->assertOk()
            ->assertSeeText('Kebutuhan mendesak');
    }

    public function test_admin_can_change_the_status_and_it_is_logged(): void
    {
        $penerima = Penerima::factory()->for($this->pertama)->create();

        $this->actingAs($this->admin)
            ->put(route('admin.penerima.update', $penerima), ['status' => 'nonaktif'])
            ->assertSessionHasNoErrors();

        $this->assertSame(StatusPenerima::Dicabut, $penerima->refresh()->status);

        $log = LogAktivitas::query()->where('aksi', 'penerima.ubah_status')->sole();
        $this->assertSame(['status' => 'aktif'], $log->data_lama);
        $this->assertSame(['status' => 'nonaktif'], $log->data_baru);
    }

    public function test_deleting_a_wrong_recipient_returns_the_registration_to_selection(): void
    {
        $penerima = Penerima::factory()->for($this->pertama)->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.penerima.destroy', $penerima))
            ->assertRedirect(route('admin.penerima.index'));

        $this->assertModelMissing($penerima);
        $this->assertSame(StatusPendaftaran::Seleksi, $this->pertama->refresh()->status);
        $this->assertDatabaseHas('log_aktivitas', ['aksi' => 'penerima.hapus']);
    }

    public function test_students_cannot_choose_recipients(): void
    {
        $this->actingAs($this->pertama->mahasiswa->user)
            ->post(route('admin.penerima.store'), ['pendaftaran_id' => $this->pertama->id])
            ->assertForbidden();
    }
}
