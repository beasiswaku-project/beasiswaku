<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusModerasi;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerasiTestimoniRequest;
use App\Models\Testimoni;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimoniController extends Controller
{
    /**
     * Display every testimonial, those waiting for moderation first.
     */
    public function index(Request $request): View
    {
        $status = StatusModerasi::tryFrom($request->string('status')->toString());

        $testimoni = Testimoni::query()
            ->with(['penerima.pendaftaran.mahasiswa.user', 'penerima.pendaftaran.program'])
            ->when($status, fn ($query, StatusModerasi $status) => $query->where('status_moderasi', $status))
            ->orderByRaw('status_moderasi = ? desc', [StatusModerasi::Menunggu->value])
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.testimoni.index', [
            'testimoni' => $testimoni,
            'status' => $status,
            'daftarStatus' => StatusModerasi::cases(),
        ]);
    }

    /**
     * Approve or reject a testimonial for the public page.
     */
    public function moderasi(ModerasiTestimoniRequest $request, Testimoni $testimoni): RedirectResponse
    {
        $testimoni->status_moderasi = $request->enum('status_moderasi', StatusModerasi::class);
        $testimoni->save();

        return back()->with('success', "Testimoni ditandai {$testimoni->status_moderasi->label()}.");
    }

    /**
     * Delete an inappropriate testimonial.
     */
    public function destroy(Testimoni $testimoni): RedirectResponse
    {
        $testimoni->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}
