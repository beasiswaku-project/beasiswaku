<x-layouts.app title="Esai pendaftar" :breadcrumbs="['Admin', 'Seleksi', 'Pendaftaran', $pendaftaran->mahasiswa->user->nama, 'Esai']">
    <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke detail pendaftaran
    </a>

    <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-ink">Esai {{ $pendaftaran->mahasiswa->user->nama }}</h1>
    <p class="mt-2 text-slate-500">Bahan penilaian komponen esai untuk {{ $pendaftaran->program->judul }}.</p>

    @if ($pendaftaran->esai)
        <x-esai.baca :esai="$pendaftaran->esai" class="mt-6" />
    @else
        <p class="mt-6 rounded-3xl border border-blue-100 bg-white shadow-glow px-5 py-12 text-center text-slate-500">Pendaftar tidak menulis esai.</p>
    @endif
</x-layouts.app>
