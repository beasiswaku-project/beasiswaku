<?php

namespace Tests\Feature\Admin;

use App\Enums\StatusJadwal;
use App\Models\Dokumen;
use App\Models\JadwalWawancara;
use App\Models\Pendaftaran;
use App\Models\Persyaratan;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JadwalWawancaraTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Pendaftaran $pendaftaran;

    private Dokumen $sktm;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->admin()->create();
        $program = Program::factory()->dibuka()->create();
        Persyaratan::factory()->for($program)->dokumen('SKTM')->create();
        $this->pendaftaran = Pendaftaran::factory()->for($program)->dikirim()->create();
        $this->sktm = Dokumen::factory()->for($this->pendaftaran)->valid()->create(['jenis_dokumen' => 'SKTM']);
    }

    /**
     * @return array<string, mixed>
     */
    private function data(array $ubah = []): array
    {
        return [
            'pendaftaran_id' => $this->pendaftaran->id,
            'tanggal' => now()->addDays(3)->format('Y-m-d\TH:i'),
            'lokasi_atau_link' => 'https://meet.example.com/abc',
            ...$ubah,
        ];
    }

    public function test_admin_can_schedule_an_interview(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.jadwal-wawancara.store'), $this->data())
            ->assertSessionHasNoErrors()
            ->assertSessionHas('success');

        $jadwal = JadwalWawancara::sole();
        $this->assertSame($this->pendaftaran->id, $jadwal->pendaftaran_id);
        $this->assertSame(StatusJadwal::Dijadwalkan, $jadwal->status);
    }

    public function test_interview_requires_every_mandatory_document_to_be_valid(): void
    {
        $this->sktm->forceFill(['status_verifikasi' => 'menunggu'])->save();

        $this->actingAs($this->admin)
            ->post(route('admin.jadwal-wawancara.store'), $this->data())
            ->assertSessionHasErrors('pendaftaran_id');

        $this->assertDatabaseCount('jadwal_wawancara', 0);
    }

    public function test_interview_cannot_be_in_the_past(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.jadwal-wawancara.store'), $this->data(['tanggal' => now()->subDay()->format('Y-m-d\TH:i')]))
            ->assertSessionHasErrors('tanggal');
    }

    public function test_an_applicant_has_one_active_interview_at_a_time(): void
    {
        JadwalWawancara::factory()->for($this->pendaftaran)->create();

        $this->actingAs($this->admin)
            ->post(route('admin.jadwal-wawancara.store'), $this->data())
            ->assertSessionHasErrors('pendaftaran_id');
    }

    public function test_admin_can_reschedule_an_interview(): void
    {
        $jadwal = JadwalWawancara::factory()->for($this->pendaftaran)->create();
        $baru = now()->addWeeks(2)->setTime(13, 30);

        $this->actingAs($this->admin)
            ->put(route('admin.jadwal-wawancara.update', $jadwal), [
                'tanggal' => $baru->format('Y-m-d\TH:i'),
                'lokasi_atau_link' => 'Ruang 201',
                'status' => 'dijadwalkan',
            ])
            ->assertSessionHasNoErrors();

        $jadwal->refresh();
        $this->assertTrue($jadwal->tanggal->equalTo($baru));
        $this->assertSame('Ruang 201', $jadwal->lokasi_atau_link);
    }

    public function test_cancelling_keeps_the_appointment_as_history(): void
    {
        $jadwal = JadwalWawancara::factory()->for($this->pendaftaran)->create();

        $this->actingAs($this->admin)
            ->delete(route('admin.jadwal-wawancara.destroy', $jadwal))
            ->assertSessionHas('success');

        $this->assertSame(StatusJadwal::Dibatalkan, $jadwal->refresh()->status);
    }

    public function test_admin_sees_every_appointment(): void
    {
        JadwalWawancara::factory()->for($this->pendaftaran)->create(['lokasi_atau_link' => 'Ruang 305']);

        $this->actingAs($this->admin)
            ->get(route('admin.jadwal-wawancara.index'))
            ->assertOk()
            ->assertSeeText('Ruang 305')
            ->assertSeeText($this->pendaftaran->mahasiswa->user->nama);

        $this->actingAs($this->admin)
            ->get(route('admin.pendaftaran.show', $this->pendaftaran))
            ->assertOk()
            ->assertSeeText('Jadwal wawancara')
            ->assertSeeText('Ruang 305');
    }

    public function test_students_only_see_their_own_appointments(): void
    {
        JadwalWawancara::factory()->for($this->pendaftaran)->create(['lokasi_atau_link' => 'Ruang 305']);
        JadwalWawancara::factory()->create(['lokasi_atau_link' => 'Ruang rahasia']);

        $this->actingAs($this->pendaftaran->mahasiswa->user)
            ->get(route('mahasiswa.jadwal-wawancara.index'))
            ->assertOk()
            ->assertSeeText('Ruang 305')
            ->assertDontSeeText('Ruang rahasia');

        $this->actingAs($this->pendaftaran->mahasiswa->user)
            ->post(route('admin.jadwal-wawancara.store'), $this->data())
            ->assertForbidden();
    }
}
