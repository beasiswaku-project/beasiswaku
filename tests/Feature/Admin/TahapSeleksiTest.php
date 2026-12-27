<?php

namespace Tests\Feature\Admin;

use App\Enums\NamaTahap;
use App\Enums\StatusTahap;
use App\Models\Program;
use App\Models\TahapSeleksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TahapSeleksiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Program $program;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->program = Program::factory()->create();
    }

    public function test_admin_sees_the_program_stages(): void
    {
        TahapSeleksi::factory()->for($this->program)->tahap(NamaTahap::Wawancara)->berjalan()->create();

        $this->actingAs($this->admin)
            ->get(route('admin.program.tahap.index', $this->program))
            ->assertOk()
            ->assertSeeText('2. Wawancara')
            ->assertSeeText('Aktif');
    }

    public function test_admin_can_add_a_stage_at_its_default_position(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.program.tahap.store', $this->program), ['nama_tahap' => 'wawancara'])
            ->assertRedirect(route('admin.program.tahap.index', $this->program))
            ->assertSessionHas('success', 'Tahap Wawancara ditambahkan. Ubah statusnya ke Aktif untuk mulai menilai.');

        $this->assertDatabaseHas('tahap_seleksi', [
            'program_id' => $this->program->id,
            'nama_tahap' => 'wawancara',
            'urutan' => 2,
            'status' => 'belum_mulai',
        ]);
    }

    public function test_a_stage_cannot_be_added_twice(): void
    {
        TahapSeleksi::factory()->for($this->program)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.program.tahap.store', $this->program), ['nama_tahap' => 'administrasi'])
            ->assertSessionHasErrors('nama_tahap');

        $this->assertSame(1, $this->program->tahapSeleksi()->count());
    }

    public function test_admin_can_reorder_and_start_a_stage(): void
    {
        $tahap = TahapSeleksi::factory()->for($this->program)->create();

        $this->actingAs($this->admin)
            ->put(route('admin.tahap.update', $tahap), ['urutan' => 4, 'status' => 'berjalan'])
            ->assertSessionHasNoErrors();

        $tahap->refresh();
        $this->assertSame(4, $tahap->urutan);
        $this->assertSame(StatusTahap::Berjalan, $tahap->status);
    }

    public function test_stage_status_cannot_move_backwards(): void
    {
        $tahap = TahapSeleksi::factory()->for($this->program)->selesai()->create();

        $this->actingAs($this->admin)
            ->put(route('admin.tahap.update', $tahap), ['urutan' => 1, 'status' => 'berjalan'])
            ->assertSessionHasErrors('status');

        $this->assertSame(StatusTahap::Selesai, $tahap->refresh()->status);
    }

    public function test_two_stages_cannot_share_a_position(): void
    {
        TahapSeleksi::factory()->for($this->program)->create();
        $wawancara = TahapSeleksi::factory()->for($this->program)->tahap(NamaTahap::Wawancara)->create();

        $this->actingAs($this->admin)
            ->put(route('admin.tahap.update', $wawancara), ['urutan' => 1, 'status' => 'belum_mulai'])
            ->assertSessionHasErrors('urutan');
    }

    public function test_only_a_stage_that_has_not_started_can_be_deleted(): void
    {
        $belumMulai = TahapSeleksi::factory()->for($this->program)->create();
        $berjalan = TahapSeleksi::factory()->for($this->program)->tahap(NamaTahap::Wawancara)->berjalan()->create();

        $this->actingAs($this->admin)->delete(route('admin.tahap.destroy', $berjalan))->assertSessionHas('error');
        $this->actingAs($this->admin)->delete(route('admin.tahap.destroy', $belumMulai))->assertSessionHas('success');

        $this->assertModelExists($berjalan);
        $this->assertModelMissing($belumMulai);
    }

    public function test_students_cannot_manage_stages(): void
    {
        $mahasiswa = User::factory()->create();

        $this->actingAs($mahasiswa)
            ->post(route('admin.program.tahap.store', $this->program), ['nama_tahap' => 'administrasi'])
            ->assertForbidden();
    }
}
