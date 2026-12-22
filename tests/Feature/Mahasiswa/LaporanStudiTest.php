<?php

namespace Tests\Feature\Mahasiswa;

use App\Enums\StatusReview;
use App\Models\LaporanStudi;
use App\Models\Penerima;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LaporanStudiTest extends TestCase
{
    use RefreshDatabase;

    private Penerima $penerima;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake();

        $this->penerima = Penerima::factory()->create();
        $this->user = $this->penerima->pendaftaran->mahasiswa->user;
    }

    public function test_recipient_can_send_a_semester_report(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.laporan-studi.store'), [
                'penerima_id' => $this->penerima->id,
                'semester' => 3,
                'ipk_semester' => '3,45',
                'kendala' => 'Biaya transportasi naik.',
                'bukti' => UploadedFile::fake()->create('khs.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('mahasiswa.laporan-studi.index'))
            ->assertSessionHas('success');

        $laporan = LaporanStudi::sole();
        $this->assertSame('3.45', $laporan->ipk_semester);
        $this->assertSame(StatusReview::Menunggu, $laporan->status_review);
        Storage::assertExists($laporan->bukti_path);
    }

    public function test_a_report_needs_a_proof_and_a_valid_gpa(): void
    {
        $this->actingAs($this->user)
            ->post(route('mahasiswa.laporan-studi.store'), ['penerima_id' => $this->penerima->id, 'semester' => 3, 'ipk_semester' => '4,5'])
            ->assertSessionHasErrors(['ipk_semester', 'bukti']);
    }

    public function test_a_semester_is_reported_once(): void
    {
        LaporanStudi::factory()->for($this->penerima)->create(['semester' => 3]);

        $this->actingAs($this->user)
            ->post(route('mahasiswa.laporan-studi.store'), [
                'penerima_id' => $this->penerima->id,
                'semester' => 3,
                'ipk_semester' => '3',
                'bukti' => UploadedFile::fake()->create('khs.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHasErrors('semester');
    }

    public function test_reports_can_only_be_sent_for_own_active_scholarship(): void
    {
        $lain = Penerima::factory()->create();
        $dicabut = Penerima::factory()->dicabut()->create();

        foreach ([$lain, $dicabut] as $penerima) {
            $this->actingAs($penerima === $dicabut ? $dicabut->pendaftaran->mahasiswa->user : $this->user)
                ->post(route('mahasiswa.laporan-studi.store'), [
                    'penerima_id' => $penerima->id,
                    'semester' => 1,
                    'ipk_semester' => '3',
                    'bukti' => UploadedFile::fake()->create('khs.pdf', 100, 'application/pdf'),
                ])
                ->assertSessionHasErrors('penerima_id');
        }

        $this->assertDatabaseCount('laporan_studi', 0);
    }

    public function test_revising_a_report_sends_it_back_for_review(): void
    {
        $laporan = LaporanStudi::factory()->for($this->penerima)->revisi()->create(['semester' => 2]);

        $this->actingAs($this->user)
            ->put(route('mahasiswa.laporan-studi.update', $laporan), ['semester' => 2, 'ipk_semester' => '3,10'])
            ->assertSessionHasNoErrors();

        $laporan->refresh();
        $this->assertSame('3.10', $laporan->ipk_semester);
        $this->assertSame(StatusReview::Menunggu, $laporan->status_review);
    }

    public function test_approved_reports_cannot_be_changed_and_reviewed_ones_cannot_be_deleted(): void
    {
        $disetujui = LaporanStudi::factory()->for($this->penerima)->disetujui()->create(['semester' => 1]);
        $revisi = LaporanStudi::factory()->for($this->penerima)->revisi()->create(['semester' => 2]);

        $this->actingAs($this->user)
            ->put(route('mahasiswa.laporan-studi.update', $disetujui), ['semester' => 1, 'ipk_semester' => '4'])
            ->assertSessionHas('error');

        $this->actingAs($this->user)
            ->delete(route('mahasiswa.laporan-studi.destroy', $revisi))
            ->assertSessionHas('error');

        $this->assertModelExists($revisi);
    }

    public function test_recipient_can_delete_a_report_waiting_for_review(): void
    {
        $laporan = LaporanStudi::factory()->for($this->penerima)->create(['bukti_path' => UploadedFile::fake()->create('khs.pdf')->store(LaporanStudi::FOLDER)]);

        $this->actingAs($this->user)
            ->delete(route('mahasiswa.laporan-studi.destroy', $laporan))
            ->assertSessionHas('success');

        $this->assertModelMissing($laporan);
        Storage::assertMissing($laporan->bukti_path);
    }

    public function test_students_cannot_touch_other_students_reports(): void
    {
        $laporan = LaporanStudi::factory()->create(['bukti_path' => UploadedFile::fake()->create('khs.pdf')->store(LaporanStudi::FOLDER)]);

        $this->actingAs($this->user)->put(route('mahasiswa.laporan-studi.update', $laporan), ['semester' => 1, 'ipk_semester' => '4'])->assertForbidden();
        $this->actingAs($this->user)->delete(route('mahasiswa.laporan-studi.destroy', $laporan))->assertForbidden();
        $this->actingAs($this->user)->get(route('laporan-studi.bukti', $laporan))->assertForbidden();
    }

    public function test_recipient_sees_reports_and_admin_review_note(): void
    {
        LaporanStudi::factory()->for($this->penerima)->revisi()->create(['semester' => 4]);

        $this->actingAs($this->user)
            ->get(route('mahasiswa.laporan-studi.index'))
            ->assertOk()
            ->assertSeeText('Semester 4')
            ->assertSeeText('Lampirkan KHS resmi.');
    }
}
