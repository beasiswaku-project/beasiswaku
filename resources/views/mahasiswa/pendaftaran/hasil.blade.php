<x-layouts.app :title="'Hasil seleksi · '.$pendaftaran->program->judul" :breadcrumbs="['Mahasiswa', 'Pendaftaran', $pendaftaran->program->judul, 'Hasil seleksi']">
    <a href="{{ route('mahasiswa.pendaftaran.show', $pendaftaran) }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke pendaftaran
    </a>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Hasil seleksi</h1>
        <x-pendaftaran.status-badge :pendaftaran="$pendaftaran" />
    </div>
    <p class="mt-2 text-slate-500">{{ $pendaftaran->program->judul }} · {{ $pendaftaran->program->penyedia->nama_penyedia }}</p>

    <dl class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
            <dt class="text-sm text-slate-500">Tahap berjalan</dt>
            <dd class="mt-1 font-semibold">{{ $tahapBerjalan?->nama_tahap->label() ?? 'Belum ada tahap yang berjalan' }}</dd>
        </div>
        <div class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
            <dt class="text-sm text-slate-500">Peringkat</dt>
            <dd class="mt-1 font-semibold">{{ $pendaftaran->peringkat ? "{$pendaftaran->peringkat} dari {$jumlahPeserta}" : '–' }}</dd>
        </div>
        <div class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
            <dt class="text-sm text-slate-500">Kuota penerima</dt>
            <dd class="mt-1 font-semibold">{{ $pendaftaran->program->kuota }}</dd>
        </div>
    </dl>

    <x-penilaian.rincian :pendaftaran="$pendaftaran" :rincian="$rincian" class="mt-6" />

    <p class="mt-4 text-sm text-slate-500">Nilai akhir = jumlah kontribusi setiap komponen. Peringkat dapat berubah selama penilaian masih berjalan; penetapan penerima dilakukan oleh Admin.</p>
</x-layouts.app>
