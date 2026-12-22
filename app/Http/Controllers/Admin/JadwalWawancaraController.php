<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusJadwal;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JadwalWawancaraRequest;
use App\Models\JadwalWawancara;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalWawancaraController extends Controller
{
    /**
     * Display every interview appointment, nearest first.
     */
    public function index(Request $request): View
    {
        $filter = $request->only(['program', 'status']);

        $jadwal = JadwalWawancara::query()
            ->with(['pendaftaran.mahasiswa.user', 'pendaftaran.program'])
            ->filter($filter)
            ->orderBy('tanggal')
            ->paginate(15)
            ->withQueryString();

        return view('admin.jadwal-wawancara.index', [
            'jadwal' => $jadwal,
            'filter' => $filter,
            'daftarProgram' => Program::query()->orderBy('judul')->get(['id', 'judul']),
            'daftarStatus' => StatusJadwal::cases(),
        ]);
    }

    /**
     * Schedule an interview for an applicant whose documents are all valid.
     */
    public function store(JadwalWawancaraRequest $request): RedirectResponse
    {
        $jadwal = new JadwalWawancara($request->safe()->only(['tanggal', 'lokasi_atau_link']));
        $jadwal->pendaftaran()->associate($request->integer('pendaftaran_id'));
        $jadwal->save();

        return back()->with('success', 'Wawancara dijadwalkan pada '.$jadwal->tanggal->translatedFormat('j F Y, H:i').'.');
    }

    /**
     * Reschedule an interview or mark it as done.
     */
    public function update(JadwalWawancaraRequest $request, JadwalWawancara $jadwalWawancara): RedirectResponse
    {
        $jadwalWawancara->fill($request->safe()->only(['tanggal', 'lokasi_atau_link']));
        $jadwalWawancara->status = $request->enum('status', StatusJadwal::class);
        $jadwalWawancara->save();

        return back()->with('success', 'Jadwal wawancara diperbarui.');
    }

    /**
     * Cancel an interview. The appointment is kept as history.
     */
    public function destroy(JadwalWawancara $jadwalWawancara): RedirectResponse
    {
        if (! $jadwalWawancara->isDijadwalkan()) {
            return back()->with('error', 'Hanya jadwal yang masih aktif yang dapat dibatalkan.');
        }

        $jadwalWawancara->status = StatusJadwal::Dibatalkan;
        $jadwalWawancara->save();

        return back()->with('success', 'Jadwal wawancara dibatalkan.');
    }
}
