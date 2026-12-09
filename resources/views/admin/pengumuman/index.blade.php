@php
    $editingId = old('_form') === 'pengumuman-edit' ? old('pengumuman_id') : null;
    $isFormError = in_array(old('_form'), ['pengumuman-create', 'pengumuman-edit'], true) && $errors->any();
@endphp

<x-layouts.app title="Pengumuman" :breadcrumbs="['Admin', 'Konten', 'Pengumuman']">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Konten</h1>
            <p class="mt-2 text-slate-500">Pengumuman umum tampil di halaman publik; pengumuman program tampil di dashboard pendaftarnya.</p>
        </div>

        <button
            type="button"
            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-linear-to-r from-blue-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:-translate-y-0.5 hover:from-blue-600 hover:to-indigo-600 focus:ring-4 focus:ring-blue-100 focus:outline-none"
            data-dialog-target="pengumuman-dialog"
            data-dialog-title="Tulis pengumuman"
            data-action="{{ route('admin.pengumuman.store') }}"
            data-fields="{{ json_encode(['_form' => 'pengumuman-create', 'pengumuman_id' => '', 'judul' => '', 'isi' => '', 'program_id' => '', 'tgl_terbit' => today()->toDateString()]) }}"
        >
            <x-icon name="plus" class="size-4" />
            Tulis pengumuman
        </button>
    </div>

    <x-konten.tabs class="mt-8" />

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <ul class="divide-y divide-blue-50">
            @forelse ($pengumuman as $item)
                <li class="flex items-start justify-between gap-4 px-5 py-4 text-sm">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-medium">{{ $item->judul }}</span>
                            <span class="rounded-md bg-slate-100 px-2 py-0.5 text-xs font-medium text-slate-600">{{ $item->program?->judul ?? 'Umum' }}</span>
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
                            aria-label="Ubah pengumuman {{ $item->judul }}"
                            title="Ubah"
                            data-dialog-target="pengumuman-dialog"
                            data-dialog-title="Ubah pengumuman"
                            data-action="{{ route('admin.pengumuman.update', $item) }}"
                            data-method="PUT"
                            data-fields="{{ json_encode(['_form' => 'pengumuman-edit', 'pengumuman_id' => $item->id, 'judul' => $item->judul, 'isi' => $item->isi, 'program_id' => $item->program_id, 'tgl_terbit' => $item->tgl_terbit?->toDateString()]) }}"
                        >
                            <x-icon name="pencil" class="size-4" />
                        </button>

                        <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}" data-confirm="Hapus pengumuman &quot;{{ $item->judul }}&quot;?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg p-2 text-red-500 hover:bg-red-50" aria-label="Hapus pengumuman {{ $item->judul }}" title="Hapus">
                                <x-icon name="trash" class="size-4" />
                            </button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="px-5 py-12 text-center text-slate-500">Belum ada pengumuman.</li>
            @endforelse
        </ul>

        @if ($pengumuman->hasPages())
            <div class="border-t border-blue-100 px-5 py-4">
                {{ $pengumuman->links() }}
            </div>
        @endif
    </section>

    <x-modal id="pengumuman-dialog" :title="$editingId ? 'Ubah pengumuman' : 'Tulis pengumuman'" :data-open-on-load="$isFormError">
        <form method="POST" action="{{ $editingId ? route('admin.pengumuman.update', $editingId) : route('admin.pengumuman.store') }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            <input type="hidden" name="_method" value="PUT" @disabled(! $editingId)>
            <input type="hidden" name="_form" value="{{ $editingId ? 'pengumuman-edit' : 'pengumuman-create' }}">
            <input type="hidden" name="pengumuman_id" value="{{ $editingId }}">

            <x-form.field name="judul" label="Judul" maxlength="200" required />
            <x-form.textarea name="isi" label="Isi" rows="6" maxlength="10000" required />

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.select name="program_id" label="Sasaran">
                    <option value="">Umum (semua pengguna)</option>
                    @foreach ($daftarProgram as $program)
                        <option value="{{ $program->id }}" @selected(old('program_id') == $program->id)>Pendaftar {{ $program->judul }}</option>
                    @endforeach
                </x-form.select>

                <x-form.field name="tgl_terbit" label="Tanggal terbit" type="date" required />
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Simpan</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
