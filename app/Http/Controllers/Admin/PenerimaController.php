<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusPencairan;
use App\Enums\StatusPendaftaran;
use App\Enums\StatusPenerima;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenerimaRequest;
use App\Http\Requests\Admin\StatusPenerimaRequest;
use App\Models\LogAktivitas;
use App\Models\Penerima;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Recipients are chosen from a program's ranking. Choosing, changing the
 * status of, and removing a recipient are logged (KF-35).
 */
class PenerimaController extends Controller
{
    /**
     * Display every recipient, searchable and filterable.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $filter = $request->only(['program', 'status']);

        $penerima = Penerima::query()
            ->with(['pendaftaran.mahasiswa.user', 'pendaftaran.program'])
            ->search($search)
            ->filter($filter)
            ->latest('tgl_penetapan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.penerima.index', [
            'penerima' => $penerima,
            'search' => $search,
            'filter' => $filter,
            'daftarProgram' => Program::query()->orderBy('judul')->get(['id', 'judul']),
            'daftarStatus' => StatusPenerima::cases(),
        ]);
    }

    /**
     * Choose a ranked applicant as a recipient and accept their registration.
     */
    public function store(PenerimaRequest $request): RedirectResponse
    {
        $pendaftaran = $request->pendaftaran();
        $catatan = ['di_luar_urutan' => $request->isDiLuarUrutan(), 'melebihi_kuota' => $request->isMelebihiKuota()];

        DB::transaction(function () use ($request, $pendaftaran, $catatan): void {
            $penerima = new Penerima;
            $penerima->tgl_penetapan = today();
            $penerima->alasan_penetapan = $request->validated('alasan_penetapan');
            $pendaftaran->penerima()->save($penerima);

            $pendaftaran->status = StatusPendaftaran::Diterima;
            $pendaftaran->save();

            LogAktivitas::catat($request->user(), 'penerima.tetapkan', $penerima, dataBaru: [
                'pendaftaran_id' => $pendaftaran->id,
                'peringkat' => $pendaftaran->peringkat,
                ...$catatan,
            ], alasan: $penerima->alasan_penetapan);
        });

        return to_route('admin.program.peringkat', $pendaftaran->program_id)
            ->with('success', "{$pendaftaran->mahasiswa->user->nama} ditetapkan sebagai penerima.");
    }

    /**
     * Display a recipient with their selection result.
     */
    public function show(Penerima $penerima): View
    {
        $penerima->load(['pendaftaran.mahasiswa.user', 'pendaftaran.mahasiswa.wilayah', 'pendaftaran.program.penyedia', 'pencairan']);

        return view('admin.penerima.show', [
            'penerima' => $penerima,
            'daftarStatus' => StatusPenerima::cases(),
            'daftarStatusPencairan' => StatusPencairan::cases(),
        ]);
    }

    /**
     * Change the recipient's status.
     */
    public function update(StatusPenerimaRequest $request, Penerima $penerima): RedirectResponse
    {
        $statusLama = $penerima->status;

        DB::transaction(function () use ($request, $penerima, $statusLama): void {
            $penerima->status = $request->enum('status', StatusPenerima::class);
            $penerima->save();

            LogAktivitas::catat($request->user(), 'penerima.ubah_status', $penerima, ['status' => $statusLama->value], ['status' => $penerima->status->value]);
        });

        return back()->with('success', "Status penerima diubah menjadi {$penerima->status->label()}.");
    }

    /**
     * Remove a wrongly chosen recipient; the registration returns to selection.
     * Recipients with recorded disbursements must be revoked instead.
     */
    public function destroy(Request $request, Penerima $penerima): RedirectResponse
    {
        if (! $penerima->isDeletable()) {
            return back()->with('error', 'Data penerima tidak dapat dihapus karena sudah memiliki catatan pencairan. Ubah statusnya menjadi Dicabut.');
        }

        DB::transaction(function () use ($request, $penerima): void {
            $penerima->delete();

            $penerima->pendaftaran->status = StatusPendaftaran::Seleksi;
            $penerima->pendaftaran->save();

            LogAktivitas::catat($request->user(), 'penerima.hapus', $penerima, [
                'pendaftaran_id' => $penerima->pendaftaran_id,
                'status' => $penerima->status->value,
                'tgl_penetapan' => $penerima->tgl_penetapan?->toDateString(),
            ]);
        });

        return to_route('admin.penerima.index')
            ->with('success', "Data penerima {$penerima->pendaftaran->mahasiswa->user->nama} dihapus.");
    }
}
