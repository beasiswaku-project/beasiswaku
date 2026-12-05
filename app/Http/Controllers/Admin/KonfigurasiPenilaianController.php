<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KonfigurasiPenilaianRequest;
use App\Models\KonfigurasiPenilaian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Scoring configuration versions are append-only (KF-36): a change always
 * creates a new version, which only applies to programs created afterwards.
 */
class KonfigurasiPenilaianController extends Controller
{
    /**
     * Display every version, newest first, with a form prefilled from the newest one.
     */
    public function index(Request $request): View
    {
        $versi = KonfigurasiPenilaian::query()->with('pembuat')->withCount('program')->orderByDesc('versi')->get();

        return view('admin.konfigurasi.index', [
            'daftarVersi' => $versi,
            'terbaru' => $versi->first() ?? new KonfigurasiPenilaian,
        ]);
    }

    /**
     * Create a new version numbered after the newest one.
     */
    public function store(KonfigurasiPenilaianRequest $request): RedirectResponse
    {
        $versi = KonfigurasiPenilaian::buatVersiBaru($request->user(), $request->bobot(), $request->ambang());

        return to_route('admin.konfigurasi-penilaian.index')
            ->with('success', "Konfigurasi versi {$versi->versi} berhasil dibuat. Versi ini dipakai program yang dibuat sesudahnya.");
    }
}
