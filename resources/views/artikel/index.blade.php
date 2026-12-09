<x-layouts.publik title="Artikel">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Tips dan panduan</h1>
    <p class="mt-2 text-slate-500">Panduan singkat untuk menyiapkan dan mendaftar beasiswa.</p>

    <form method="GET" action="{{ route('artikel.index') }}" role="search" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
        <div class="relative w-full sm:max-w-sm">
            <label for="q" class="sr-only">Cari artikel</label>
            <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
            <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari artikel" class="block w-full rounded-xl border border-blue-100 bg-white py-2.5 pr-3.5 pl-10 text-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none">
        </div>

        @if ($daftarKategori->isNotEmpty())
            <label for="kategori" class="sr-only">Kategori</label>
            <select id="kategori" name="kategori" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
                <option value="">Semua kategori</option>
                @foreach ($daftarKategori as $item)
                    <option value="{{ $item }}" @selected($kategori === $item)>{{ $item }}</option>
                @endforeach
            </select>
        @endif

        <x-button variant="secondary">Cari</x-button>
    </form>

    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($artikel as $item)
            <article class="flex flex-col rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
                @if ($item->kategori)
                    <p class="text-xs font-semibold tracking-wider text-blue-600 uppercase">{{ $item->kategori }}</p>
                @endif
                <h2 class="mt-1 font-semibold">
                    <a href="{{ route('artikel.show', $item) }}" class="hover:text-blue-600">{{ $item->judul }}</a>
                </h2>
                <p class="mt-2 line-clamp-3 flex-1 text-sm text-slate-600">{{ $item->isi }}</p>
                <p class="mt-4 text-xs text-slate-500">{{ $item->tgl_terbit->translatedFormat('j F Y') }}</p>
            </article>
        @empty
            <p class="rounded-3xl border border-blue-100 bg-white shadow-glow px-5 py-12 text-center text-slate-500 sm:col-span-2 lg:col-span-3">
                {{ $search !== '' || $kategori !== '' ? 'Tidak ada artikel yang cocok.' : 'Belum ada artikel.' }}
            </p>
        @endforelse
    </div>

    @if ($artikel->hasPages())
        <div class="mt-6">{{ $artikel->links() }}</div>
    @endif
</x-layouts.publik>
