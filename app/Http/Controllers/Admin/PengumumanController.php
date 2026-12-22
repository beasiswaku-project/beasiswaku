<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengumumanRequest;
use App\Models\Pengumuman;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PengumumanController extends Controller
{
    /**
     * Display every announcement, published and scheduled.
     */
    public function index(): View
    {
        return view('admin.pengumuman.index', [
            'pengumuman' => Pengumuman::query()->with(['program', 'penulis'])->orderByDesc('tgl_terbit')->orderByDesc('id')->paginate(10),
            'daftarProgram' => Program::query()->orderBy('judul')->get(['id', 'judul']),
        ]);
    }

    /**
     * Publish a new announcement written by the current admin.
     */
    public function store(PengumumanRequest $request): RedirectResponse
    {
        $pengumuman = new Pengumuman($request->validated());
        $pengumuman->penulis()->associate($request->user());
        $pengumuman->save();

        return to_route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$pengumuman->judul}\" berhasil disimpan.");
    }

    /**
     * Change an announcement.
     */
    public function update(PengumumanRequest $request, Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->update($request->validated());

        return to_route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$pengumuman->judul}\" berhasil diperbarui.");
    }

    /**
     * Delete an announcement.
     */
    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return to_route('admin.pengumuman.index')
            ->with('success', "Pengumuman \"{$pengumuman->judul}\" berhasil dihapus.");
    }
}
