@php
    $editingId = old('_form') === 'artikel-edit' ? old('artikel_id') : null;
    $isFormError = in_array(old('_form'), ['artikel-create', 'artikel-edit'], true) && $errors->any();
@endphp

<x-layouts.app title="Artikel" :breadcrumbs="['Admin', 'Konten', 'Artikel']">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Konten</h1>
            <p class="mt-2 text-slate-500">Artikel tips dan panduan tampil di halaman publik dan dapat dicari siapa saja.</p>
        </div>

        <button
            type="button"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-linear-to-r from-blue-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:-translate-y-0.5 hover:from-blue-600 hover:to-indigo-600 focus:ring-4 focus:ring-blue-100 focus:outline-none"
            data-dialog-target="artikel-dialog"
            data-dialog-title="Tulis artikel"
            data-action="{{ route('admin.artikel.store') }}"
            data-fields="{{ json_encode(['_form' => 'artikel-create', 'artikel_id' => '', 'judul' => '', 'isi' => '', 'kategori' => '', 'tgl_terbit' => today()->toDateString()]) }}"
        >
            <x-icon name="plus" class="size-4" />
            Tulis artikel
        </button>
    </div>

    <x-konten.tabs class="mt-8" />

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="border-b border-blue-100 p-5">
            <form method="GET" action="{{ route('admin.artikel.index') }}" role="search" class="relative w-full sm:max-w-xs">
                <label for="q" class="sr-only">Cari artikel</label>
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Cari judul atau isi" class="block w-full rounded-xl border border-blue-100 bg-white py-2.5 pr-3.5 pl-10 text-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none">
            </form>
        </div>

        <ul class="divide-y divide-blue-50">
            @forelse ($artikel as $item)
                <li class="flex items-start justify-between gap-4 px-5 py-4 text-sm">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-medium">{{ $item->judul }}</span>
                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">{{ $item->kategori ?? 'Tanpa kategori' }}</span>
                            @unless ($item->isTerbit())
                                <span class="rounded-md bg-amber-50 px-2 py-0.5 text-xs font-medium text-amber-700">Terjadwal</span>
                            @endunless
                        </div>
                        <p class="mt-1 line-clamp-2 text-slate-600">{{ $item->isi }}</p>
                        <p class="mt-1 text-xs text-slate-500">{{ $item->tgl_terbit?->translatedFormat('j F Y') }} · {{ $item->penulis->nama }}</p>
                    </div>

                    <div class="flex shrink-0 items-center gap-1">
                        <button
                            type="button"
                            class="rounded-lg p-2 text-slate-700 hover:bg-blue-50"
                            aria-label="Ubah artikel {{ $item->judul }}"
                            title="Ubah"
                            data-dialog-target="artikel-dialog"
                            data-dialog-title="Ubah artikel"
                            data-action="{{ route('admin.artikel.update', $item) }}"
                            data-method="PUT"
                            data-fields="{{ json_encode(['_form' => 'artikel-edit', 'artikel_id' => $item->id, 'judul' => $item->judul, 'isi' => $item->isi, 'kategori' => $item->kategori, 'tgl_terbit' => $item->tgl_terbit?->toDateString()]) }}"
                        >
                            <x-icon name="pencil" class="size-4" />
                        </button>

                        <form method="POST" action="{{ route('admin.artikel.destroy', $item) }}" data-confirm="Hapus artikel &quot;{{ $item->judul }}&quot;?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg p-2 text-red-500 hover:bg-red-50" aria-label="Hapus artikel {{ $item->judul }}" title="Hapus">
                                <x-icon name="trash" class="size-4" />
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="px-5 py-12 text-center text-slate-500">{{ $search !== '' ? 'Tidak ada artikel yang cocok dengan pencarian ini.' : 'Belum ada artikel.' }}</li>
            @endforelse
        </ul>

        @if ($artikel->hasPages())
            <div class="border-t border-blue-100 px-5 py-4">
                {{ $artikel->links() }}
            </div>
        @endif
    </section>

    <x-modal id="artikel-dialog" :title="$editingId ? 'Ubah artikel' : 'Tulis artikel'" :data-open-on-load="$isFormError">
        <form method="POST" action="{{ $editingId ? route('admin.artikel.update', $editingId) : route('admin.artikel.store') }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            <input type="hidden" name="_method" value="PUT" @disabled(! $editingId)>
            <input type="hidden" name="_form" value="{{ $editingId ? 'artikel-edit' : 'artikel-create' }}">
            <input type="hidden" name="artikel_id" value="{{ $editingId }}">

            <x-form.field name="judul" label="Judul" maxlength="200" required />
            <x-form.textarea name="isi" label="Isi" rows="10" maxlength="50000" required />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.field name="kategori" label="Kategori (opsional)" maxlength="100" placeholder="Contoh: Dokumen" />

                <x-form.field name="tgl_terbit" label="Tanggal terbit" type="date" required />
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Simpan</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
