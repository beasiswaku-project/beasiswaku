<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\StatusPenerima;
use App\Enums\StatusReview;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\LaporanStudiRequest;
use App\Models\LaporanStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LaporanStudiController extends Controller
{
    /**
     * Display the student's progress reports for every scholarship they received.
     */
    public function index(Request $request): View
    {
        $penerima = $request->user()->mahasiswa
            ?->penerima()
            ->with(['pendaftaran.program', 'laporanStudi'])
            ->get() ?? collect();

        return view('mahasiswa.laporan-studi.index', [
            'penerima' => $penerima,
            'penerimaAktif' => $penerima->filter(fn ($item): bool => $item->status === StatusPenerima::Aktif)->values(),
        ]);
    }

    /**
     * Send a semester report with its proof file stored on the private disk.
     */
    public function store(LaporanStudiRequest $request): RedirectResponse
    {
        $laporan = new LaporanStudi($request->safe()->only(['semester', 'ipk_semester', 'kendala']));
        $laporan->penerima_id = $request->integer('penerima_id');
        $laporan->bukti_path = $request->file('bukti')->store(LaporanStudi::FOLDER);
        $laporan->save();

        return to_route('mahasiswa.laporan-studi.index')
            ->with('success', "Laporan semester {$laporan->semester} berhasil dikirim.");
    }

    /**
     * Revise a report that has not been approved; it goes back to the review queue.
     */
    public function update(LaporanStudiRequest $request, LaporanStudi $laporanStudi): RedirectResponse
    {
        if (! $laporanStudi->isDapatDiubah()) {
            return back()->with('error', 'Laporan yang sudah disetujui tidak dapat diubah.');
        }

        $laporanStudi->fill($request->safe()->only(['semester', 'ipk_semester', 'kendala']));
        $laporanStudi->status_review = StatusReview::Menunggu;

        if ($request->hasFile('bukti')) {
            $buktiLama = $laporanStudi->bukti_path;
            $laporanStudi->bukti_path = $request->file('bukti')->store(LaporanStudi::FOLDER);

            if ($buktiLama) {
                Storage::delete($buktiLama);
            }
        }

        $laporanStudi->save();

        return to_route('mahasiswa.laporan-studi.index')
            ->with('success', "Laporan semester {$laporanStudi->semester} berhasil diperbarui dan menunggu tinjauan.");
    }

    /**
     * Delete a report that has not been reviewed yet, together with its proof file.
     */
    public function destroy(LaporanStudi $laporanStudi): RedirectResponse
    {
        Gate::authorize('delete', $laporanStudi);

        if (! $laporanStudi->isDapatDihapus()) {
            return back()->with('error', 'Laporan yang sudah ditinjau tidak dapat dihapus.');
        }

        $laporanStudi->delete();

        if ($laporanStudi->bukti_path) {
            Storage::delete($laporanStudi->bukti_path);
        }

        return to_route('mahasiswa.laporan-studi.index')
            ->with('success', "Laporan semester {$laporanStudi->semester} berhasil dihapus.");
    }
}
