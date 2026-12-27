<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NamaTahap;
use App\Enums\StatusTahap;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TahapSeleksiRequest;
use App\Models\Program;
use App\Models\TahapSeleksi;
use App\Services\ScoringService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TahapSeleksiController extends Controller
{
    /**
     * Display the program's selection stages and the ones not added yet.
     */
    public function index(Program $program): View
    {
        $program->load(['penyedia', 'tahapSeleksi']);

        $aktif = $program->tahapSeleksi->pluck('nama_tahap');

        return view('admin.tahap.index', [
            'program' => $program,
            'tahapTersedia' => array_values(array_filter(NamaTahap::cases(), fn (NamaTahap $tahap): bool => ! $aktif->contains($tahap))),
            'daftarStatus' => StatusTahap::cases(),
        ]);
    }

    /**
     * Add a fixed stage to the program at its default position. It starts as
     * "Belum aktif" until the admin moves its status forward.
     */
    public function store(TahapSeleksiRequest $request, Program $program): RedirectResponse
    {
        $nama = $request->enum('nama_tahap', NamaTahap::class);

        $tahap = new TahapSeleksi;
        $tahap->nama_tahap = $nama;
        $tahap->urutan = $program->tahapSeleksi()->where('urutan', $nama->urutanBawaan())->exists()
            ? $program->tahapSeleksi()->max('urutan') + 1
            : $nama->urutanBawaan();
        $program->tahapSeleksi()->save($tahap);

        return to_route('admin.program.tahap.index', $program)
            ->with('success', "Tahap {$nama->label()} ditambahkan. Ubah statusnya ke Aktif untuk mulai menilai.");
    }

    /**
     * Change a stage's order or move its status forward. Closing the
     * administrative stage locks the economic score (KF-30): from then on
     * only valid assistance proofs count.
     */
    public function update(TahapSeleksiRequest $request, TahapSeleksi $tahap, ScoringService $scoring): RedirectResponse
    {
        DB::transaction(function () use ($request, $tahap, $scoring): void {
            $status = $request->enum('status', StatusTahap::class);
            $isAdministrasiDitutup = $tahap->nama_tahap === NamaTahap::Administrasi
                && ! $tahap->isSelesai()
                && $status === StatusTahap::Selesai;

            $tahap->urutan = $request->integer('urutan');
            $tahap->status = $status;
            $tahap->save();

            if ($isAdministrasiDitutup) {
                $scoring->hitungUlang($tahap->program, kunciSkorEkonomi: true);
            }
        });

        return to_route('admin.program.tahap.index', $tahap->program_id)
            ->with('success', "Tahap {$tahap->nama_tahap->label()} diperbarui menjadi {$tahap->status->label()}.");
    }

    /**
     * Remove a stage that has not started, so no score is lost.
     */
    public function destroy(TahapSeleksi $tahap): RedirectResponse
    {
        if (! $tahap->isDeletable()) {
            return to_route('admin.program.tahap.index', $tahap->program_id)
                ->with('error', "Tahap {$tahap->nama_tahap->label()} tidak dapat dihapus karena sudah berjalan.");
        }

        $tahap->delete();

        return to_route('admin.program.tahap.index', $tahap->program_id)
            ->with('success', "Tahap {$tahap->nama_tahap->label()} berhasil dihapus.");
    }
}
