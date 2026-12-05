<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusReview;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ReviewLaporanStudiRequest;
use App\Models\LaporanStudi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanStudiController extends Controller
{
    /**
     * Display every progress report, waiting ones first.
     */
    public function index(Request $request): View
    {
        $status = StatusReview::tryFrom($request->string('status')->toString());

        $laporan = LaporanStudi::query()
            ->with(['penerima.pendaftaran.mahasiswa.user', 'penerima.pendaftaran.program'])
            ->when($status, fn ($query, StatusReview $status) => $query->where('status_review', $status))
            ->orderByRaw('status_review = ? desc', [StatusReview::Menunggu->value])
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.laporan-studi.index', [
            'laporan' => $laporan,
            'status' => $status,
            'daftarStatus' => StatusReview::cases(),
        ]);
    }

    /**
     * Approve a report or ask for a revision with a note.
     */
    public function review(ReviewLaporanStudiRequest $request, LaporanStudi $laporanStudi): RedirectResponse
    {
        $laporanStudi->status_review = $request->enum('status_review', StatusReview::class);
        $laporanStudi->catatan = $request->validated('catatan');
        $laporanStudi->save();

        return back()->with('success', "Laporan semester {$laporanStudi->semester} ditandai {$laporanStudi->status_review->label()}.");
    }
}
