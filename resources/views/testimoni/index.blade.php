<x-layouts.publik title="Testimoni">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Cerita penerima beasiswa</h1>
    <p class="mt-2 text-slate-500">Pengalaman mahasiswa yang mendapatkan beasiswa melalui {{ config('app.name') }}.</p>

    <div class="mt-8 grid gap-4 sm:grid-cols-2">
        @forelse ($testimoni as $item)
            <figure class="rounded-3xl border border-blue-100 bg-white shadow-glow p-6">
                <blockquote class="whitespace-pre-line text-slate-800">“{{ $item->isi }}”</blockquote>
                <figcaption class="mt-4 text-sm">
                    <span class="font-semibold">{{ $item->penerima->pendaftaran->mahasiswa->user->nama }}</span>
                    <span class="text-slate-500">· {{ $item->penerima->pendaftaran->program->judul }}</span>
                </figcaption>
            </figure>
        @empty
            <p class="rounded-3xl border border-blue-100 bg-white shadow-glow px-5 py-12 text-center text-slate-500 sm:col-span-2">Belum ada testimoni.</p>
        @endforelse
    </div>

    @if ($testimoni->hasPages())
        <div class="mt-6">{{ $testimoni->links() }}</div>
    @endif
</x-layouts.publik>
