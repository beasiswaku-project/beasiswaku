<x-layouts.app :title="'Hasil seleksi · '.$pendaftaran->program->judul" :breadcrumbs="['Mahasiswa', 'Pendaftaran', $pendaftaran->program->judul, 'Hasil seleksi']">
    <a href="{{ route('mahasiswa.pendaftaran.show', $pendaftaran) }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-500 hover:text-gray-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke pendaftaran
    </a>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <h1 class="text-3xl font-semibold tracking-tight">Hasil seleksi</h1>
        <x-pendaftaran.status-badge :pendaftaran="$pendaftaran" />
    </div>
    <p class="mt-2 text-gray-500">{{ $pendaftaran->program->judul }} · {{ $pendaftaran->program->penyedia->nama_penyedia }}</p>

    <dl class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <dt class="text-sm text-gray-500">Tahap berjalan</dt>
            <dd class="mt-1 font-semibold">{{ $tahapBerjalan?->nama_tahap->label() ?? 'Belum ada tahap yang berjalan' }}</dd>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <dt class="text-sm text-gray-500">Peringkat</dt>
            <dd class="mt-1 font-semibold">{{ $pendaftaran->peringkat ? "{$pendaftaran->peringkat} dari {$jumlahPeserta}" : '–' }}</dd>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-5">
            <dt class="text-sm text-gray-500">Kuota penerima</dt>
            <dd class="mt-1 font-semibold">{{ $pendaftaran->program->kuota }}</dd>
        </div>
    </dl>

    <x-penilaian.rincian :pendaftaran="$pendaftaran" :rincian="$rincian" class="mt-6" />

    <p class="mt-4 text-sm text-gray-500">Nilai akhir = jumlah kontribusi setiap komponen. Peringkat dapat berubah selama penilaian masih berjalan; penetapan penerima dilakukan oleh Admin.</p>
</x-layouts.app>
