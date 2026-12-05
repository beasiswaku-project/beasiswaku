<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArtikelController extends Controller
{
    /**
     * Display published articles; anyone can search them by keyword and category.
     */
    public function index(Request $request): View
    {
        $search = $request->string('q')->trim()->toString();
        $kategori = $request->string('kategori')->trim()->toString();

        return view('artikel.index', [
            'artikel' => Artikel::query()->terbit()->search($search)->dalamKategori($kategori)->paginate(9)->withQueryString(),
            'search' => $search,
            'kategori' => $kategori,
            'daftarKategori' => Artikel::query()->terbit()->reorder()->whereNotNull('kategori')->distinct()->orderBy('kategori')->pluck('kategori'),
        ]);
    }

    /**
     * Display a published article.
     */
    public function show(Artikel $artikel): View
    {
        abort_unless($artikel->isTerbit(), 404);

        return view('artikel.show', ['artikel' => $artikel]);
    }
}
