<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusPencairan;
use App\Models\Pencairan;
use App\Models\Penerima;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PencairanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Penerima $penerima;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $this->penerima = Penerima::factory()->create();
    }

    public function test_admin_can_record_a_disbursement(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.penerima.pencairan.store', $this->penerima), [
                'periode' => 'Semester Ganjil 2026/2027',
                'jumlah' => '2.400.000',
                'status' => 'menunggu',
            ])
            ->assertRedirect(route('admin.penerima.show', $this->penerima))
            ->assertSessionHas('success');

        $pencairan = Pencairan::sole();
        $this->assertSame('2400000.00', $pencairan->jumlah);
        $this->assertSame(StatusPencairan::Menunggu, $pencairan->status);
        $this->assertNull($pencairan->tgl_cair);
    }

    public function test_a_disbursed_record_needs_its_date(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.penerima.pencairan.store', $this->penerima), ['periode' => 'Januari', 'jumlah' => '1000000', 'status' => 'dicairkan'])
            ->assertSessionHasErrors('tgl_cair');
    }

    public function test_a_period_is_recorded_once(): void
    {
        Pencairan::factory()->for($this->penerima)->create(['periode' => 'Januari']);

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.pencairan.store', $this->penerima), ['periode' => 'Januari', 'jumlah' => '1000000', 'status' => 'menunggu'])
            ->assertSessionHasErrors('periode');
    }

    public function test_revoked_recipients_get_no_new_disbursement(): void
    {
        $dicabut = Penerima::factory()->dicabut()->create();

        $this->actingAs($this->admin)
            ->post(route('admin.penerima.pencairan.store', $dicabut), ['periode' => 'Januari', 'jumlah' => '1000000', 'status' => 'menunggu'])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pencairan', 0);
    }

    public function test_admin_can_mark_a_disbursement_as_disbursed(): void
    {
        $pencairan = Pencairan::factory()->for($this->penerima)->create(['periode' => 'Januari']);

        $this->actingAs($this->admin)
            ->put(route('admin.pencairan.update', $pencairan), [
                'periode' => 'Januari',
                'jumlah' => '1500000',
                'status' => 'dicairkan',
                'tgl_cair' => today()->toDateString(),
            ])
            ->assertSessionHasNoErrors();

        $pencairan->refresh();
        $this->assertSame(StatusPencairan::Dicairkan, $pencairan->status);
        $this->assertTrue($pencairan->tgl_cair->isToday());
    }

    public function test_admin_can_delete_a_wrong_entry_and_recipient_with_disbursements_is_kept(): void
    {
        $pencairan = Pencairan::factory()->for($this->penerima)->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.penerima.destroy', $this->penerima))
            ->assertSessionHas('error');
        $this->assertModelExists($this->penerima);

        $this->actingAs($this->admin)
            ->delete(route('admin.pencairan.destroy', $pencairan))
            ->assertSessionHas('success');
        $this->assertModelMissing($pencairan);
    }

    public function test_disbursements_are_listed_on_the_recipient_page(): void
    {
        Pencairan::factory()->for($this->penerima)->dicairkan()->create(['periode' => 'Semester Genap']);

        $this->actingAs($this->admin)
            ->get(route('admin.penerima.show', $this->penerima))
            ->assertOk()
            ->assertSeeText('Semester Genap')
            ->assertSeeText('Cair');
    }

    public function test_students_only_see_their_own_disbursements(): void
    {
        Pencairan::factory()->for($this->penerima)->create(['periode' => 'Periode saya']);
        Pencairan::factory()->create(['periode' => 'Periode orang lain']);

        $mahasiswa = $this->penerima->pendaftaran->mahasiswa->user;

        $this->actingAs($mahasiswa)
            ->get(route('mahasiswa.pencairan.index'))
            ->assertOk()
            ->assertSeeText('Periode saya')
            ->assertDontSeeText('Periode orang lain');

        $this->actingAs($mahasiswa)
            ->post(route('admin.penerima.pencairan.store', $this->penerima), ['periode' => 'X', 'jumlah' => '1', 'status' => 'menunggu'])
            ->assertForbidden();
    }
}
