<?php

namespace App\Http\Controllers\Admin;

use App\Enums\KomponenPenilaian;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\HapusPenilaianRequest;
use App\Http\Requests\Admin\PenilaianRequest;
use App\Models\LogAktivitas;
use App\Models\Pendaftaran;
use App\Models\Penilaian;
use App\Services\ScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Admins score each applicant per component and stage. Every change is
 * logged and immediately recalculates the program's final scores and ranking
 * in the same transaction, so nothing is ever saved halfway (KNF-08).
 */
class PenilaianController extends Controller
{
    public function __construct(private ScoringService $scoring) {}

    /**
     * Display the applicant's score breakdown and the scores entered so far.
     */
    public function index(Pendaftaran $pendaftaran): View
    {
        abort_if($pendaftaran->isDraft(), 404);

        $pendaftaran->load(['mahasiswa.user', 'program.konfigurasi', 'program.tahapSeleksi', 'penilaian.tahap']);

        return view('admin.penilaian.index', [
            'pendaftaran' => $pendaftaran,
            'rincian' => $this->scoring->rincian($pendaftaran, $pendaftaran->program->konfigurasi),
            'daftarKomponen' => array_values(array_filter(
                KomponenPenilaian::cases(),
                fn (KomponenPenilaian $komponen): bool => $pendaftaran->nilaiKomponen($komponen) === null,
            )),
        ]);
    }

    /**
     * Enter a component score during its active stage.
     */
    public function store(PenilaianRequest $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        abort_if($pendaftaran->isDraft(), 404);

        $komponen = $request->komponen();

        DB::transaction(function () use ($request, $pendaftaran, $komponen): void {
            $penilaian = new Penilaian;
            $penilaian->komponen = $komponen;
            $penilaian->nilai = (float) $request->validated('nilai');
            $penilaian->catatan = $request->validated('catatan');
            $penilaian->tahap()->associate($pendaftaran->program->tahap($komponen->tahap()));
            $pendaftaran->penilaian()->save($penilaian);

            LogAktivitas::catat($request->user(), 'penilaian.tambah', $penilaian, dataBaru: $this->dataLog($penilaian));

            $this->scoring->hitungUlang($pendaftaran->program);
        });

        return to_route('admin.pendaftaran.penilaian.index', $pendaftaran)
            ->with('success', "Nilai {$komponen->label()} berhasil disimpan. Peringkat sudah dihitung ulang.");
    }

    /**
     * Revise a score; the old and new values are logged.
     */
    public function update(PenilaianRequest $request, Penilaian $penilaian): RedirectResponse
    {
        DB::transaction(function () use ($request, $penilaian): void {
            $dataLama = $this->dataLog($penilaian);

            $penilaian->nilai = (float) $request->validated('nilai');
            $penilaian->catatan = $request->validated('catatan');
            $penilaian->save();

            LogAktivitas::catat($request->user(), 'penilaian.revisi', $penilaian, $dataLama, $this->dataLog($penilaian));

            $this->scoring->hitungUlang($penilaian->pendaftaran->program);
        });

        return to_route('admin.pendaftaran.penilaian.index', $penilaian->pendaftaran_id)
            ->with('success', "Nilai {$penilaian->komponen->label()} berhasil direvisi. Peringkat sudah dihitung ulang.");
    }

    /**
     * Soft delete a wrongly entered score with the reason recorded.
     */
    public function destroy(HapusPenilaianRequest $request, Penilaian $penilaian): RedirectResponse
    {
        DB::transaction(function () use ($request, $penilaian): void {
            $penilaian->alasan_hapus = $request->validated('alasan_hapus');
            $penilaian->save();
            $penilaian->delete();

            LogAktivitas::catat($request->user(), 'penilaian.hapus', $penilaian, $this->dataLog($penilaian), alasan: $penilaian->alasan_hapus);

            $this->scoring->hitungUlang($penilaian->pendaftaran->program);
        });

        return to_route('admin.pendaftaran.penilaian.index', $penilaian->pendaftaran_id)
            ->with('success', "Nilai {$penilaian->komponen->label()} dihapus. Peringkat sudah dihitung ulang.");
    }

    /**
     * @return array{komponen: string, nilai: float, catatan: string|null}
     */
    private function dataLog(Penilaian $penilaian): array
    {
        return [
            'komponen' => $penilaian->komponen->value,
            'nilai' => $penilaian->nilai,
            'catatan' => $penilaian->catatan,
        ];
    }
}
