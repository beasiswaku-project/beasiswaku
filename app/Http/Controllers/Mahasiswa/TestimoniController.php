<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Enums\StatusModerasi;
use App\Enums\StatusPenerima;
use App\Http\Controllers\Controller;
use App\Http\Requests\Mahasiswa\TestimoniRequest;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TestimoniController extends Controller
{
    /**
     * Display the student's scholarships with their testimonials.
     */
    public function index(Request $request): View
    {
        $penerima = $request->user()->mahasiswa
            ?->penerima()
            ->where('penerima.status', '!=', StatusPenerima::Dicabut)
            ->with(['pendaftaran.program', 'testimoni'])
            ->get() ?? collect();

        return view('mahasiswa.testimoni.index', ['penerima' => $penerima]);
    }

    /**
     * Write a testimonial; it waits for moderation before it is shown.
     */
    public function store(TestimoniRequest $request): RedirectResponse
    {
        $testimoni = new Testimoni($request->safe()->only(['isi']));
        $testimoni->penerima_id = $request->integer('penerima_id');
        $testimoni->save();

        return to_route('mahasiswa.testimoni.index')
            ->with('success', 'Testimoni terkirim dan akan tampil setelah disetujui Admin.');
    }

    /**
     * Edit a testimonial; it goes back to moderation.
     */
    public function update(TestimoniRequest $request, Testimoni $testimoni): RedirectResponse
    {
        $testimoni->fill($request->safe()->only(['isi']));
        $testimoni->status_moderasi = StatusModerasi::Menunggu;
        $testimoni->save();

        return to_route('mahasiswa.testimoni.index')
            ->with('success', 'Testimoni diperbarui dan menunggu moderasi ulang.');
    }

    /**
     * Delete the student's own testimonial.
     */
    public function destroy(Testimoni $testimoni): RedirectResponse
    {
        Gate::authorize('delete', $testimoni);

        $testimoni->delete();

        return to_route('mahasiswa.testimoni.index')->with('success', 'Testimoni berhasil dihapus.');
    }
}
