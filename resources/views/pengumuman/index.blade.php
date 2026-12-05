<x-layouts.publik title="Pengumuman">
    <h1 class="text-3xl font-semibold tracking-tight">Pengumuman</h1>
    <p class="mt-2 text-gray-500">Informasi resmi seputar beasiswa dari {{ config('app.name') }}.</p>

    <div class="mt-8 space-y-4">
        @forelse ($pengumuman as $item)
            <article class="rounded-xl border border-gray-200 bg-white p-6" aria-labelledby="pengumuman-{{ $item->id }}">
                <p class="text-sm text-gray-500"><time datetime="{{ $item->tgl_terbit->toDateString() }}">{{ $item->tgl_terbit->translatedFormat('j F Y') }}</time></p>
                <h2 id="pengumuman-{{ $item->id }}" class="mt-1 text-lg font-semibold">{{ $item->judul }}</h2>
                <p class="mt-3 whitespace-pre-line text-gray-700">{{ $item->isi }}</p>
            </article>
        @empty
            <p class="rounded-xl border border-gray-200 bg-white px-5 py-12 text-center text-gray-500">Belum ada pengumuman.</p>
        @endforelse
    </div>

    @if ($pengumuman->hasPages())
        <div class="mt-6">{{ $pengumuman->links() }}</div>
    @endif
</x-layouts.publik>
