@php
    $editingId = old('_form') === 'laporan-edit' ? old('laporan_id') : null;
    $isLaporanError = in_array(old('_form'), ['laporan-create', 'laporan-edit'], true) && $errors->any();
@endphp

<x-layouts.app title="Laporan studi" :breadcrumbs="['Mahasiswa', 'Beasiswa saya', 'Laporan studi']">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Beasiswa saya</h1>
            <p class="mt-2 text-slate-500">Kirim laporan perkembangan studi setiap semester selama menerima beasiswa.</p>
        </div>

        @if ($penerimaAktif->isNotEmpty())
            <button
                type="button"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-full bg-linear-to-r from-blue-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:-translate-y-0.5 hover:from-blue-600 hover:to-indigo-600 focus:ring-4 focus:ring-blue-100 focus:outline-none"
                data-dialog-target="laporan-dialog"
                data-dialog-title="Kirim laporan"
                data-action="{{ route('mahasiswa.laporan-studi.store') }}"
                data-fields="{{ json_encode(['_form' => 'laporan-create', 'laporan_id' => '', 'semester' => '', 'ipk_semester' => '', 'kendala' => '']) }}"
            >
                <x-icon name="plus" class="size-4" />
                Kirim laporan
            </button>
        @endif
    </div>

    <x-penerimaan.tabs class="mt-8" />

    <x-flash class="mt-6" />

    @forelse ($penerima as $item)
        <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow" aria-labelledby="penerima-{{ $item->id }}-title">
            <div class="flex items-center justify-between gap-4 border-b border-blue-100 p-5">
                <h2 id="penerima-{{ $item->id }}-title" class="font-semibold">{{ $item->pendaftaran->program->judul }}</h2>
                <x-penerima.status-badge :penerima="$item" />
            </div>

            <ul class="divide-y divide-blue-50">
                @forelse ($item->laporanStudi as $laporan)
                    <li class="flex flex-col gap-3 px-5 py-4 text-sm sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-medium">Semester {{ $laporan->semester }} · IPK {{ number_format((float) $laporan->ipk_semester, 2, ',', '.') }}</span>
                                <x-laporan-studi.status-badge :laporan="$laporan" />
                            </div>
                            @if ($laporan->kendala)
                                <p class="mt-1 whitespace-pre-line text-slate-600">{{ $laporan->kendala }}</p>
                            @endif
                            @if ($laporan->catatan)
                                <p class="mt-1 text-amber-700">Catatan Admin: {{ $laporan->catatan }}</p>
                            @endif
                        </div>

                        <div class="flex shrink-0 items-center gap-1">
                            @if ($laporan->bukti_path)
                                <a href="{{ route('laporan-studi.bukti', $laporan) }}" class="rounded-lg px-2 py-1.5 font-medium text-blue-600 hover:bg-blue-50">Bukti</a>
                            @endif

                            @if ($laporan->isDapatDiubah())
                                <button
                                    type="button"
                                    class="rounded-lg p-2 text-slate-700 hover:bg-blue-50"
                                    aria-label="Ubah laporan semester {{ $laporan->semester }}"
                                    title="Ubah"
                                    data-dialog-target="laporan-dialog"
                                    data-dialog-title="Ubah laporan"
                                    data-action="{{ route('mahasiswa.laporan-studi.update', $laporan) }}"
                                    data-method="PUT"
                                    data-fields="{{ json_encode(['_form' => 'laporan-edit', 'laporan_id' => $laporan->id, 'semester' => $laporan->semester, 'ipk_semester' => $laporan->ipk_semester, 'kendala' => $laporan->kendala]) }}"
                                >
                                    <x-icon name="pencil" class="size-4" />
                                </button>
                            @endif

                            @if ($laporan->isDapatDihapus())
                                <form method="POST" action="{{ route('mahasiswa.laporan-studi.destroy', $laporan) }}" data-confirm="Hapus laporan semester {{ $laporan->semester }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded-lg p-2 text-red-500 hover:bg-red-50" aria-label="Hapus laporan semester {{ $laporan->semester }}" title="Hapus">
                                        <x-icon name="trash" class="size-4" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-slate-500">Belum ada laporan untuk beasiswa ini.</li>
                @endforelse
            </ul>
        </section>
    @empty
        <section class="mt-6 rounded-3xl border border-blue-100 bg-white shadow-glow px-5 py-12 text-center text-sm text-slate-500">
            Laporan studi tersedia setelah kamu ditetapkan sebagai penerima beasiswa.
        </section>
    @endforelse

    @if ($penerimaAktif->isNotEmpty())
        <x-modal id="laporan-dialog" :title="$editingId ? 'Ubah laporan' : 'Kirim laporan'" :data-open-on-load="$isLaporanError">
            <form
                method="POST"
                action="{{ $editingId ? route('mahasiswa.laporan-studi.update', $editingId) : route('mahasiswa.laporan-studi.store') }}"
                enctype="multipart/form-data"
                class="space-y-5 px-6 py-5"
                novalidate
            >
                @csrf
                <input type="hidden" name="_method" value="PUT" @disabled(! $editingId)>
                <input type="hidden" name="_form" value="{{ $editingId ? 'laporan-edit' : 'laporan-create' }}">
                <input type="hidden" name="laporan_id" value="{{ $editingId }}">

                @if ($penerimaAktif->count() > 1)
                    <x-form.select name="penerima_id" label="Beasiswa" placeholder="Pilih beasiswa">
                        @foreach ($penerimaAktif as $item)
                            <option value="{{ $item->id }}" @selected(old('penerima_id') == $item->id)>{{ $item->pendaftaran->program->judul }}</option>
                        @endforeach
                    </x-form.select>
                @else
                    <input type="hidden" name="penerima_id" value="{{ $penerimaAktif->first()->id }}">
                @endif

                <div class="grid gap-4 sm:grid-cols-2">
                    <x-form.field name="semester" label="Semester" type="number" min="1" max="14" required />
                    <x-form.field name="ipk_semester" label="IPK semester" inputmode="decimal" placeholder="Contoh: 3,45" required />
                </div>

                <x-form.textarea name="kendala" label="Kendala (opsional)" maxlength="2000" />

                <x-form.file name="bukti" label="Bukti (KHS atau transkrip)" accept=".pdf,.jpg,.jpeg,.png" description="PDF, JPG, atau PNG, maksimal 2 MB. Saat mengubah, kosongkan jika tidak mengganti file." />

                <div class="flex justify-end gap-3 pt-2">
                    <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                    <x-button>Simpan</x-button>
                </div>
            </form>
        </x-modal>
    @endif
</x-layouts.app>
