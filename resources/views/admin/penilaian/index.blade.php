@php
    $nama = $pendaftaran->mahasiswa->user->nama;
    $editingId = old('_form') === 'penilaian-edit' ? old('penilaian_id') : null;
    $hapusId = old('_form') === 'penilaian-hapus' ? old('penilaian_id') : null;
@endphp

<x-layouts.app :title="'Penilaian · '.$nama" :breadcrumbs="['Admin', 'Seleksi', 'Pendaftaran', $nama, 'Penilaian']">
    <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke detail pendaftaran
    </a>

    <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Penilaian</h1>
            <p class="mt-2 text-slate-500">{{ $nama }} · {{ $pendaftaran->program->judul }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.pendaftaran.prestasi', $pendaftaran) }}" class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Prestasi</a>
            <a href="{{ route('admin.pendaftaran.esai', $pendaftaran) }}" class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Esai</a>
            <a href="{{ route('admin.program.peringkat', $pendaftaran->program) }}" class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Peringkat program</a>
        </div>
    </div>

    <x-flash class="mt-6" />

    <x-penilaian.rincian :pendaftaran="$pendaftaran" :rincian="$rincian" class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow" aria-labelledby="nilai-title">
        <div class="border-b border-blue-100 p-5">
            <h2 id="nilai-title" class="font-semibold">Nilai yang diinput</h2>
            <p class="mt-1 text-sm text-slate-500">Setiap revisi dan penghapusan dicatat pada log aktivitas.</p>
        </div>

        <ul class="divide-y divide-blue-50">
            @forelse ($pendaftaran->penilaian as $penilaian)
                <li class="flex items-start justify-between gap-4 px-5 py-4 text-sm">
                    <div class="min-w-0">
                        <p class="font-medium">{{ $penilaian->komponen->label() }}: <span class="tabular-nums">{{ number_format($penilaian->nilai, 2, ',', '.') }}</span></p>
                        <p class="text-slate-500">Tahap {{ $penilaian->tahap->nama_tahap->label() }}{{ $penilaian->catatan ? ' · '.$penilaian->catatan : '' }}</p>
                    </div>

                    <div class="flex shrink-0 items-center gap-1">
                        <button
                            type="button"
                            class="rounded-lg p-2 text-slate-700 hover:bg-blue-50"
                            aria-label="Revisi nilai {{ $penilaian->komponen->label() }}"
                            title="Revisi"
                            data-dialog-target="penilaian-dialog"
                            data-action="{{ route('admin.penilaian.update', $penilaian) }}"
                            data-method="PUT"
                            data-fields="{{ json_encode(['_form' => 'penilaian-edit', 'penilaian_id' => $penilaian->id, 'nilai' => $penilaian->nilai, 'catatan' => $penilaian->catatan]) }}"
                        >
                            <x-icon name="pencil" class="size-4" />
                        </button>
                        <button
                            type="button"
                            class="rounded-lg p-2 text-red-500 hover:bg-red-50"
                            aria-label="Hapus nilai {{ $penilaian->komponen->label() }}"
                            title="Hapus"
                            data-dialog-target="hapus-penilaian-dialog"
                            data-action="{{ route('admin.penilaian.destroy', $penilaian) }}"
                            data-method="DELETE"
                            data-fields="{{ json_encode(['penilaian_id' => $penilaian->id, 'alasan_hapus' => '']) }}"
                        >
                            <x-icon name="trash" class="size-4" />
                        </button>
                    </div>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-slate-500">Belum ada nilai yang diinput.</li>
            @endforelse
        </ul>
    </section>

    @if ($daftarKomponen)
        <section class="mt-6 rounded-3xl border border-blue-100 bg-white shadow-glow p-5" aria-labelledby="input-title">
            <h2 id="input-title" class="font-semibold">Input nilai</h2>
            <p class="mt-1 text-sm text-slate-500">Prestasi dan esai dinilai pada tahap administrasi, wawancara pada tahap wawancara. Rentang nilai 0–100.</p>

            <form method="POST" action="{{ route('admin.pendaftaran.penilaian.store', $pendaftaran) }}" class="mt-4 grid gap-4 sm:grid-cols-3" novalidate>
                @csrf

                <x-form.select name="komponen" label="Komponen" placeholder="Pilih komponen" required>
                    @foreach ($daftarKomponen as $komponen)
                        <option value="{{ $komponen->value }}" @selected(old('komponen') === $komponen->value)>{{ $komponen->label() }}</option>
                    @endforeach
                </x-form.select>

                <x-form.field name="nilai" label="Nilai" inputmode="decimal" placeholder="0–100" required />

                <x-form.field name="catatan" label="Catatan (opsional)" maxlength="1000" />

                <div class="sm:col-span-3">
                    <x-button>Simpan nilai</x-button>
                </div>
            </form>
        </section>
    @endif

    <x-modal id="penilaian-dialog" title="Revisi nilai" :data-open-on-load="$editingId && $errors->any()">
        <form method="POST" action="{{ $editingId ? route('admin.penilaian.update', $editingId) : '#' }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            <input type="hidden" name="_method" value="PUT">
            <input type="hidden" name="_form" value="penilaian-edit">
            <input type="hidden" name="penilaian_id" value="{{ $editingId }}">

            <x-form.field name="nilai" id="nilai-revisi" label="Nilai" inputmode="decimal" required />
            <x-form.textarea name="catatan" id="catatan-revisi" label="Catatan (opsional)" maxlength="1000" />

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Simpan revisi</x-button>
            </div>
        </form>
    </x-modal>

    <x-modal id="hapus-penilaian-dialog" title="Hapus nilai" :data-open-on-load="$hapusId && $errors->has('alasan_hapus')">
        <form method="POST" action="{{ $hapusId ? route('admin.penilaian.destroy', $hapusId) : '#' }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            <input type="hidden" name="_method" value="DELETE">
            <input type="hidden" name="_form" value="penilaian-hapus">
            <input type="hidden" name="penilaian_id" value="{{ $hapusId }}">

            <x-form.textarea name="alasan_hapus" label="Alasan penghapusan" maxlength="500" required />

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Hapus nilai</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
