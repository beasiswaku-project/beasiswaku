@use('App\Enums\StatusModerasi')

<x-layouts.app title="Testimoni" :breadcrumbs="['Admin', 'Konten', 'Testimoni']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Konten</h1>
    <p class="mt-2 text-slate-500">Hanya testimoni yang disetujui yang tampil di halaman publik.</p>

    <x-konten.tabs class="mt-8" />

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="border-b border-blue-100 p-5">
            <form method="GET" action="{{ route('admin.testimoni.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <label for="filter-status" class="sr-only">Filter status</label>
                <select id="filter-status" name="status" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
                    <option value="">Semua status</option>
                    @foreach ($daftarStatus as $item)
                        <option value="{{ $item->value }}" @selected($status === $item)>{{ $item->label() }}</option>
                    @endforeach
                </select>
                <x-button variant="secondary">Terapkan</x-button>
            </form>
        </div>

        <ul class="divide-y divide-blue-50">
            @forelse ($testimoni as $item)
                <li class="flex flex-col gap-4 px-5 py-4 text-sm lg:flex-row lg:items-start lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-medium">{{ $item->penerima->pendaftaran->mahasiswa->user->nama }}</span>
                            <span class="text-slate-500">· {{ $item->penerima->pendaftaran->program->judul }}</span>
                            <x-testimoni.status-badge :testimoni="$item" />
                        </div>
                        <p class="mt-2 whitespace-pre-line text-slate-700">{{ $item->isi }}</p>
                    </div>

                    <div class="flex shrink-0 items-center gap-2">
                        @unless ($item->status_moderasi === StatusModerasi::Disetujui)
                            <form method="POST" action="{{ route('admin.testimoni.moderasi', $item) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status_moderasi" value="{{ StatusModerasi::Disetujui->value }}">
                                <x-button variant="secondary">Setujui</x-button>
                            </form>
                        @endunless
                        @unless ($item->status_moderasi === StatusModerasi::Ditolak)
                            <form method="POST" action="{{ route('admin.testimoni.moderasi', $item) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status_moderasi" value="{{ StatusModerasi::Ditolak->value }}">
                                <x-button variant="secondary">Tolak</x-button>
                            </form>
                        @endunless
                        <form method="POST" action="{{ route('admin.testimoni.destroy', $item) }}" data-confirm="Hapus testimoni ini?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg p-2.5 text-red-500 hover:bg-red-50" aria-label="Hapus testimoni" title="Hapus">
                                <x-icon name="trash" class="size-4" />
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="px-5 py-12 text-center text-slate-500">Belum ada testimoni.</li>
            @endforelse
        </ul>

        @if ($testimoni->hasPages())
            <div class="border-t border-blue-100 px-5 py-4">
                {{ $testimoni->links() }}
            </div>
        @endif
    </section>
</x-layouts.app>
