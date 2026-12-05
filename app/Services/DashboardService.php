<?php

namespace App\Services;

use App\Enums\StatusPendaftaran;
use App\Enums\StatusPenerima;
use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use App\Models\Pendaftaran;
use App\Models\Penerima;
use App\Models\Program;
use App\Models\Wilayah;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

/**
 * Aggregates for the admin dashboard (KF-33) and the gap dashboard (KF-34,
 * subbab 4.6.4). Indicators use the snapshot taken at submission, so they
 * reflect conditions at selection time, and are only shown as aggregates.
 */
class DashboardService
{
    /**
     * Operational summary for the admin dashboard.
     *
     * @return array{
     *     beasiswaAktif: int,
     *     totalPendaftar: int,
     *     totalDiterima: int,
     *     rasioDiterima: float|null,
     *     perStatus: array<string, int>,
     *     dokumenMenunggu: int,
     *     deadlineTerdekat: Collection<int, Program>,
     * }
     */
    public function ringkasanAdmin(): array
    {
        $perStatus = Pendaftaran::query()
            ->terkirim()
            ->toBase()
            ->selectRaw('status, count(*) as jumlah')
            ->groupBy('status')
            ->pluck('jumlah', 'status');

        $totalPendaftar = (int) $perStatus->sum();
        $totalDiterima = Penerima::query()->count();

        return [
            'beasiswaAktif' => Program::query()->terbuka()->count(),
            'totalPendaftar' => $totalPendaftar,
            'totalDiterima' => $totalDiterima,
            'rasioDiterima' => $totalPendaftar > 0 ? round($totalDiterima / $totalPendaftar * 100, 1) : null,
            'perStatus' => collect(StatusPendaftaran::untukAdmin())
                ->mapWithKeys(fn (StatusPendaftaran $status): array => [$status->label() => (int) ($perStatus[$status->value] ?? 0)])
                ->all(),
            'dokumenMenunggu' => Dokumen::query()
                ->where('status_verifikasi', StatusVerifikasi::Menunggu)
                ->whereHas('pendaftaran', fn (Builder $query) => $query->terkirim())
                ->count(),
            'deadlineTerdekat' => Program::query()->terbuka()->with('penyedia')->withCount('pendaftaran')->orderBy('deadline')->limit(5)->get(),
        ];
    }

    /**
     * Gap indicators of Tabel 4.17 for the recipients chosen in the given
     * year and program. The population is every active or graduated
     * recipient; revoked recipients are left out.
     *
     * @return array{
     *     populasi: int,
     *     persenKurangMampu: float|null,
     *     persen3t: float|null,
     *     sebaranProvinsi: list<array{provinsi: string, jumlah: int, persen: float}>,
     *     pembanding: array{pendaftar: array{jumlah: int, persenKurangMampu: float|null, persen3t: float|null}, penerima: array{jumlah: int, persenKurangMampu: float|null, persen3t: float|null}},
     * }
     */
    public function kesenjangan(?int $programId, ?int $tahun): array
    {
        $penerima = Pendaftaran::query()
            ->whereHas('penerima', fn (Builder $query) => $query
                ->whereIn('status', [StatusPenerima::Aktif, StatusPenerima::Lulus])
                ->when($tahun, fn (Builder $query, int $tahun) => $query->whereYear('tgl_penetapan', $tahun)))
            ->when($programId, fn (Builder $query, int $id) => $query->where('program_id', $id))
            ->with(['dokumen', 'program.konfigurasi'])
            ->get();

        $pendaftarValid = Pendaftaran::query()
            ->terkirim()
            ->when($programId, fn (Builder $query, int $id) => $query->where('program_id', $id))
            ->when($tahun, fn (Builder $query, int $tahun) => $query->whereYear('tgl_kirim', $tahun))
            ->with(['dokumen', 'mahasiswa', 'program.konfigurasi', 'program.persyaratan'])
            ->get()
            ->filter(fn (Pendaftaran $pendaftaran): bool => $pendaftaran->isDokumenWajibValid());

        $provinsi = Wilayah::query()
            ->whereIn('id', $penerima->pluck('snapshot_ekonomi.wilayah_id')->filter()->unique())
            ->pluck('provinsi', 'id');

        $ringkasanPenerima = $this->proporsi($penerima);

        return [
            'populasi' => $penerima->count(),
            'persenKurangMampu' => $ringkasanPenerima['persenKurangMampu'],
            'persen3t' => $ringkasanPenerima['persen3t'],
            'sebaranProvinsi' => $penerima
                ->countBy(fn (Pendaftaran $pendaftaran): string => $provinsi[$pendaftaran->snapshot_ekonomi['wilayah_id'] ?? 0] ?? 'Tidak diketahui')
                ->sortDesc()
                ->map(fn (int $jumlah, string $nama): array => [
                    'provinsi' => $nama,
                    'jumlah' => $jumlah,
                    'persen' => $this->persen($jumlah, $penerima->count()),
                ])
                ->values()
                ->all(),
            'pembanding' => [
                'pendaftar' => $this->proporsi($pendaftarValid),
                'penerima' => $ringkasanPenerima,
            ],
        ];
    }

    /**
     * Years in which recipients were chosen, newest first, for the period filter.
     *
     * @return list<int>
     */
    public function daftarTahun(): array
    {
        return Penerima::query()
            ->whereNotNull('tgl_penetapan')
            ->pluck('tgl_penetapan')
            ->map(fn ($tanggal): int => (int) $tanggal->format('Y'))
            ->unique()
            ->sortDesc()
            ->values()
            ->all();
    }

    /**
     * Low income per subbab 4.6.4: a valid KIP-K proof, a valid DTSEN proof
     * within the decile limit, or a per-capita income at or below the
     * threshold of the program's configuration version.
     */
    public function isKurangMampu(Pendaftaran $pendaftaran): bool
    {
        $snapshot = $pendaftaran->snapshot_ekonomi ?? [];
        $konfigurasi = $pendaftaran->program->konfigurasi;

        $isValid = fn (string $jenis): bool => $pendaftaran->dokumen->contains(
            fn (Dokumen $dokumen): bool => $dokumen->jenis_dokumen === $jenis && $dokumen->status_verifikasi === StatusVerifikasi::Valid,
        );

        $perKapita = (float) ($snapshot['penghasilan_ortu'] ?? 0) / max(1, (int) ($snapshot['jml_tanggungan'] ?? 1));

        return (($snapshot['punya_kipk'] ?? false) && $isValid(Dokumen::BUKTI_KIPK))
            || (($snapshot['terdaftar_dtsen'] ?? false) && ($snapshot['desil_dtsen'] ?? PHP_INT_MAX) <= $konfigurasi->desilDtsenMaksimum() && $isValid(Dokumen::BUKTI_DTSEN))
            || $perKapita <= $konfigurasi->ambangKurangMampu();
    }

    /**
     * @param  Collection<int, Pendaftaran>  $pendaftaran
     * @return array{jumlah: int, persenKurangMampu: float|null, persen3t: float|null}
     */
    private function proporsi(Collection $pendaftaran): array
    {
        return [
            'jumlah' => $pendaftaran->count(),
            'persenKurangMampu' => $this->persen($pendaftaran->filter($this->isKurangMampu(...))->count(), $pendaftaran->count()),
            'persen3t' => $this->persen($pendaftaran->filter(fn (Pendaftaran $item): bool => (bool) ($item->snapshot_ekonomi['is_3t'] ?? false))->count(), $pendaftaran->count()),
        ];
    }

    private function persen(int $jumlah, int $total): ?float
    {
        return $total > 0 ? round($jumlah / $total * 100, 1) : null;
    }
}
