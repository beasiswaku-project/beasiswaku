<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JenisPenyedia;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PenyediaRequest;
use App\Models\LogAktivitas;
use App\Models\Penyedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PenyediaController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $jenis = $request->string('jenis')->toString();
        $status = $request->string('status')->toString();

        $penyedia = Penyedia::query()
            ->search($search)
            ->ofJenis($jenis)
            ->ofStatus($status)
            ->withCount('programs')
            ->orderBy('nama_penyedia')
            ->paginate(10)
            ->withQueryString();

        return view('admin.penyedia.index', [
            'penyedia' => $penyedia,
            'search' => $search,
            'jenis' => $jenis,
            'status' => $status,
            'daftarJenis' => JenisPenyedia::cases(),
        ]);
    }

    public function store(PenyediaRequest $request): RedirectResponse
    {
        $penyedia = Penyedia::create($request->validated());

        return to_route('admin.penyedia.index')
            ->with('success', "Penyedia \"{$penyedia->nama_penyedia}\" berhasil ditambahkan.");
    }

    public function show(Penyedia $penyedia): View
    {
        $penyedia->loadCount('programs')->load(['programs' => fn ($query) => $query->latest('id')]);

        return view('admin.penyedia.show', [
            'penyedia' => $penyedia,
            'daftarJenis' => JenisPenyedia::cases(),
        ]);
    }

    public function update(PenyediaRequest $request, Penyedia $penyedia): RedirectResponse
    {
        $penyedia->update($request->validated());

        return back()->with('success', "Penyedia \"{$penyedia->nama_penyedia}\" berhasil diperbarui.");
    }

    public function destroy(Penyedia $penyedia): RedirectResponse
    {
        if (! $penyedia->isDeletable()) {
            return back()->with('error', "Penyedia \"{$penyedia->nama_penyedia}\" tidak dapat dihapus karena masih memiliki program beasiswa.");
        }

        $penyedia->delete();

        return to_route('admin.penyedia.index')
            ->with('success', "Penyedia \"{$penyedia->nama_penyedia}\" berhasil dihapus.");
    }

    public function toggleStatus(Request $request, Penyedia $penyedia): RedirectResponse
    {
        $penyedia->update([
            'is_active' => ! $penyedia->is_active,
        ]);

        LogAktivitas::catat($request->user(), 'penyedia.ubah_status', $penyedia, ['is_active' => ! $penyedia->is_active], ['is_active' => $penyedia->is_active]);

        $status = $penyedia->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with(
            'success',
            "Penyedia \"{$penyedia->nama_penyedia}\" berhasil {$status}."
        );
    }
}
