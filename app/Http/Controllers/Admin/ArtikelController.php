<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArtikelRequest;
use App\Models\Artikel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    /**
     * Display every article, published and scheduled, searchable by keyword.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();

        return view('admin.artikel.index', [
            'artikel' => Artikel::query()->with('penulis')->search($search)->orderByDesc('tgl_terbit')->orderByDesc('id')->paginate(10)->withQueryString(),
            'search' => $search,
        ]);
    }

    /**
     * Store a new article written by the current admin.
     */
    public function store(ArtikelRequest $request): RedirectResponse
    {
        $artikel = new Artikel($request->validated());
        $artikel->penulis()->associate($request->user());
        $artikel->save();

        return to_route('admin.artikel.index')
            ->with('success', "Artikel \"{$artikel->judul}\" berhasil disimpan.");
    }

    /**
     * Change an article.
     */
    public function update(ArtikelRequest $request, Artikel $artikel): RedirectResponse
    {
        $artikel->update($request->validated());

        return to_route('admin.artikel.index')
            ->with('success', "Artikel \"{$artikel->judul}\" berhasil diperbarui.");
    }

    /**
     * Delete an article.
     */
    public function destroy(Artikel $artikel): RedirectResponse
    {
        $artikel->delete();

        return to_route('admin.artikel.index')
            ->with('success', "Artikel \"{$artikel->judul}\" berhasil dihapus.");
    }
}
