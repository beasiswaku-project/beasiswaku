<x-layouts.app title="Prestasi pendaftar" :breadcrumbs="['Admin', 'Seleksi', 'Pendaftaran', $pendaftaran->mahasiswa->user->nama, 'Prestasi']">
    <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke detail pendaftaran
    </a>

    <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-ink">Prestasi {{ $pendaftaran->mahasiswa->user->nama }}</h1>
    <p class="mt-2 text-slate-500">Bahan penilaian komponen prestasi/organisasi untuk {{ $pendaftaran->program->judul }}.</p>

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <x-prestasi.tabel :daftar-prestasi="$pendaftaran->mahasiswa->prestasi" />
    </section>
</x-layouts.app>
