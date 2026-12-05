<x-layouts.publik :title="$artikel->judul">
    <a href="{{ route('artikel.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-500 hover:text-gray-900">
        <x-icon name="chevron-left" class="size-4" />
        Semua artikel
    </a>

    <article class="mt-4 rounded-xl border border-gray-200 bg-white p-6 sm:p-10">
        @if ($artikel->kategori)
            <p class="text-xs font-semibold tracking-wider text-blue-600 uppercase">{{ $artikel->kategori }}</p>
        @endif
        <h1 class="mt-1 text-3xl font-semibold tracking-tight">{{ $artikel->judul }}</h1>
        <p class="mt-2 text-sm text-gray-500"><time datetime="{{ $artikel->tgl_terbit->toDateString() }}">{{ $artikel->tgl_terbit->translatedFormat('j F Y') }}</time></p>

        <div class="mt-6 max-w-prose leading-relaxed whitespace-pre-line text-gray-800">{{ $artikel->isi }}</div>
    </article>
</x-layouts.publik>
