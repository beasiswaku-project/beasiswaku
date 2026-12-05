@php
    $pendaftaran = $penerima->pendaftaran;
    $nama = $pendaftaran->mahasiswa->user->nama;
@endphp

<x-layouts.app :title="$nama" :breadcrumbs="['Admin', 'Penerima', $nama]">
    <a href="{{ route('admin.penerima.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-500 hover:text-gray-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke daftar penerima
    </a>

    <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="text-3xl font-semibold tracking-tight">{{ $nama }}</h1>
                <x-penerima.status-badge :penerima="$penerima" />
            </div>
            <p class="mt-2 text-gray-500">{{ $pendaftaran->program->judul }} · {{ $pendaftaran->program->penyedia->nama_penyedia }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold transition hover:bg-gray-50">Pendaftaran</a>

            @if ($penerima->pencairan->isEmpty())
                <form method="POST" action="{{ route('admin.penerima.destroy', $penerima) }}" data-confirm="Hapus data penerima {{ $nama }}? Pendaftarannya kembali ke tahap seleksi.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                        <x-icon name="trash" class="size-4" />
                        Hapus
                    </button>
                </form>
            @endif
        </div>
    </div>

    <x-flash class="mt-6" />

    <dl class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <dt class="text-sm text-gray-500">Peringkat</dt>
            <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $pendaftaran->peringkat ?? '–' }}</dd>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <dt class="text-sm text-gray-500">Nilai akhir</dt>
            <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $pendaftaran->nilai_akhir === null ? '–' : number_format((float) $pendaftaran->nilai_akhir, 2, ',', '.') }}</dd>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <dt class="text-sm text-gray-500">Ditetapkan</dt>
            <dd class="mt-1 font-semibold">{{ $penerima->tgl_penetapan?->translatedFormat('j F Y') ?? '–' }}</dd>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <dt class="text-sm text-gray-500">Wilayah asal</dt>
            <dd class="mt-1 font-semibold">{{ $pendaftaran->mahasiswa->wilayah->kabupaten }}</dd>
        </div>
    </dl>

    @if ($penerima->alasan_penetapan)
        <section class="mt-6 rounded-xl border border-gray-200 bg-white p-5" aria-labelledby="alasan-title">
            <h2 id="alasan-title" class="font-semibold">Alasan penetapan</h2>
            <p class="mt-2 text-sm whitespace-pre-line text-gray-700">{{ $penerima->alasan_penetapan }}</p>
        </section>
    @endif

    <section class="mt-6 rounded-xl border border-gray-200 bg-white p-5" aria-labelledby="status-title">
        <h2 id="status-title" class="font-semibold">Status penerima</h2>

        <form method="POST" action="{{ route('admin.penerima.update', $penerima) }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
            @csrf
            @method('PUT')

            <x-form.select name="status" label="Ubah status" class="sm:w-60">
                @foreach ($daftarStatus as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $penerima->status->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-form.select>

            <x-button variant="secondary">Simpan status</x-button>
        </form>
    </section>

    <x-pencairan.admin :penerima="$penerima" :daftar-status="$daftarStatusPencairan" class="mt-6" />
</x-layouts.app>
