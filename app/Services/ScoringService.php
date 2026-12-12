<?php

namespace App\Services;

use App\Enums\KomponenPenilaian;
use App\Enums\StatusPendaftaran;
use App\Enums\StatusVerifikasi;
use App\Models\Dokumen;
use App\Models\KonfigurasiPenilaian;
use App\Models\Mahasiswa;
use App\Models\Pendaftaran;
use App\Models\Program;
use Illuminate\Support\Facades\DB;

/**
 * Computes the economic score, final score, and ranking described in the
 * proposal (subbab 4.6.1 and 4.6.2). Every calculation uses the scoring
 * configuration version of the program, so the same data and version always
 * produce the same result (KNF-14).
 */
class ScoringService
{
    /**
     * S_penghasilan: parents' monthly income divided by the number of family
     * members they support (at least 1), converted with Tabel 4.13.
     */
    public function skorPenghasilan(float $penghasilanOrtu, int $jumlahTanggungan, KonfigurasiPenilaian $konfigurasi): int
    {
        $perKapita = $penghasilanOrtu / max(1, $jumlahTanggungan);

        foreach ($konfigurasi->batasPenghasilan() as $batas) {
            if ($perKapita <= $batas['maksimum']) {
                return $batas['skor'];
            }
        }

        return 0;
    }

    /**
     * SE = weighted S_penghasilan + S_bantuan + S_wilayah, on a 0–100 scale.
     */
    public function skorEkonomi(float $skorPenghasilan, float $skorBantuan, float $skorWilayah, KonfigurasiPenilaian $konfigurasi): float
    {
        $bobot = $konfigurasi->bobotSkorEkonomi();

        return round($bobot['penghasilan'] * $skorPenghasilan + $bobot['bantuan'] * $skorBantuan + $bobot['wilayah'] * $skorWilayah, 2);
    }

    /**
     * S_IPK = (GPA ÷ 4.00) × 100.
     */
    public function skorIpk(?float $ipk): float
    {
        return round(min(4, max(0, (float) $ipk)) / 4 * 100, 2);
    }

    /**
     * NA = weighted SE, S_IPK, and the admin-entered scores; a component that
     * has not been scored yet counts as 0.
     *
     * @param  array{ekonomi: float|null, ipk: float|null, prestasi: float|null, esai: float|null, wawancara: float|null}  $skor
     */
    public function nilaiAkhir(array $skor, KonfigurasiPenilaian $konfigurasi): float
    {
        $total = 0.0;

        foreach ($konfigurasi->bobotNilaiAkhir() as $komponen => $bobot) {
            $total += $bobot * (float) ($skor[$komponen] ?? 0);
        }

        return round($total, 2);
    }

    /**
     * The registration's official economic score, from its submission snapshot
     * and the verification of its assistance proofs (Tabel 4.14). Before the
     * administrative stage closes, a proof still waiting for verification
     * counts provisionally; when `$final` is true only valid proofs count.
     */
    public function skorEkonomiPendaftaran(Pendaftaran $pendaftaran, KonfigurasiPenilaian $konfigurasi, bool $final = false): float
    {
        $snapshot = $pendaftaran->snapshot_ekonomi ?? [];

        $isTerbukti = function (string $jenisDokumen) use ($pendaftaran, $final): bool {
            $status = $pendaftaran->dokumen->firstWhere('jenis_dokumen', $jenisDokumen)?->status_verifikasi;

            return $final
                ? $status === StatusVerifikasi::Valid
                : $status !== null && $status !== StatusVerifikasi::TidakValid;
        };

        $isKipk = ($snapshot['punya_kipk'] ?? false) && $isTerbukti(Dokumen::BUKTI_KIPK);
        $isDtsen = ($snapshot['terdaftar_dtsen'] ?? false)
            && ($snapshot['desil_dtsen'] ?? PHP_INT_MAX) <= $konfigurasi->desilDtsenMaksimum()
            && $isTerbukti(Dokumen::BUKTI_DTSEN);

        return $this->skorEkonomi(
            $this->skorPenghasilan((float) ($snapshot['penghasilan_ortu'] ?? 0), (int) ($snapshot['jml_tanggungan'] ?? 1), $konfigurasi),
            $isKipk || $isDtsen ? 100 : 0,
            (float) ($snapshot['skor_prioritas_wilayah'] ?? 0),
            $konfigurasi,
        );
    }

    /**
     * A preview of the economic score from the student's current profile,
     * shown on their dashboard. Declared assistance status counts as if
     * proven; the official score is computed from the submission snapshot.
     */
    public function pratinjauSkorEkonomi(Mahasiswa $mahasiswa, KonfigurasiPenilaian $konfigurasi): ?float
    {
        if ($mahasiswa->penghasilan_ortu === null) {
            return null;
        }

        $isBantuan = $mahasiswa->punya_kipk
            || ($mahasiswa->terdaftar_dtsen && $mahasiswa->desil_dtsen !== null && $mahasiswa->desil_dtsen <= $konfigurasi->desilDtsenMaksimum());

        return $this->skorEkonomi(
            $this->skorPenghasilan((float) $mahasiswa->penghasilan_ortu, (int) $mahasiswa->jml_tanggungan, $konfigurasi),
            $isBantuan ? 100 : 0,
            (float) ($mahasiswa->wilayah?->skor_prioritas ?? 0),
            $konfigurasi,
        );
    }

    /**
     * Every component of the registration's final score with its weight and
     * weighted contribution, for the admin and the student to trace the result.
     *
     * @return list<array{komponen: string, label: string, skor: float|null, bobot: float, kontribusi: float|null}>
     */
    public function rincian(Pendaftaran $pendaftaran, KonfigurasiPenilaian $konfigurasi): array
    {
        $skor = $this->skorKomponen($pendaftaran);
        $label = [
            'ekonomi' => 'Skor kebutuhan ekonomi',
            'ipk' => 'IPK',
            ...collect(KomponenPenilaian::cases())->mapWithKeys(fn (KomponenPenilaian $komponen): array => [$komponen->value => $komponen->label()]),
        ];

        $rincian = [];

        foreach ($konfigurasi->bobotNilaiAkhir() as $komponen => $bobot) {
            $rincian[] = [
                'komponen' => $komponen,
                'label' => $label[$komponen],
                'skor' => $skor[$komponen],
                'bobot' => $bobot,
                'kontribusi' => $skor[$komponen] === null ? null : round($bobot * $skor[$komponen], 2),
            ];
        }

        return $rincian;
    }

    /**
     * Recalculate the program's economic scores (unless locked), final scores,
     * and ranking in one transaction. Applicants are ranked by final score,
     * then economic score, then earliest submission; rejected applicants are
     * left unranked. Pass `$kunciSkorEkonomi` when the administrative stage
     * closes to compute the final, locked economic score.
     */
    public function hitungUlang(Program $program, bool $kunciSkorEkonomi = false): void
    {
        DB::transaction(function () use ($program, $kunciSkorEkonomi): void {
            $program->loadMissing(['konfigurasi', 'tahapSeleksi']);
            $isPerbaruiSkorEkonomi = $kunciSkorEkonomi || ! $program->isSkorEkonomiTerkunci();

            $pendaftaran = $program->pendaftaran()
                ->terkirim()
                ->with(['dokumen', 'penilaian'])
                ->lockForUpdate()
                ->get();

            foreach ($pendaftaran as $item) {
                if ($isPerbaruiSkorEkonomi || $item->skor_ekonomi === null) {
                    $item->skor_ekonomi = $this->skorEkonomiPendaftaran($item, $program->konfigurasi, final: $kunciSkorEkonomi || $program->isSkorEkonomiTerkunci());
                }

                $item->nilai_akhir = $this->nilaiAkhir($this->skorKomponen($item), $program->konfigurasi);
                $item->peringkat = null;
            }

            $pendaftaran
                ->reject(fn (Pendaftaran $item): bool => $item->status === StatusPendaftaran::TidakLolos)
                ->sortBy([
                    fn (Pendaftaran $a, Pendaftaran $b): int => (float) $b->nilai_akhir <=> (float) $a->nilai_akhir,
                    fn (Pendaftaran $a, Pendaftaran $b): int => (float) $b->skor_ekonomi <=> (float) $a->skor_ekonomi,
                    fn (Pendaftaran $a, Pendaftaran $b): int => $a->tgl_kirim <=> $b->tgl_kirim,
                ])
                ->values()
                ->each(fn (Pendaftaran $item, int $index) => $item->peringkat = $index + 1);

            $pendaftaran->each(fn (Pendaftaran $item) => $item->save());
        });
    }

    /**
     * @return array{ekonomi: float|null, ipk: float|null, prestasi: float|null, esai: float|null, wawancara: float|null}
     */
    private function skorKomponen(Pendaftaran $pendaftaran): array
    {
        $ipk = $pendaftaran->snapshot_ekonomi['ipk_terakhir'] ?? null;

        return [
            'ekonomi' => $pendaftaran->skor_ekonomi === null ? null : (float) $pendaftaran->skor_ekonomi,
            'ipk' => $ipk === null ? null : $this->skorIpk((float) $ipk),
            'prestasi' => $pendaftaran->nilaiKomponen(KomponenPenilaian::Prestasi),
            'esai' => $pendaftaran->nilaiKomponen(KomponenPenilaian::Esai),
            'wawancara' => $pendaftaran->nilaiKomponen(KomponenPenilaian::Wawancara),
        ];
    }
}
