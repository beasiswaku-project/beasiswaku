<x-layouts.app title="Dashboard" :breadcrumbs="['Admin', 'Dashboard']">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Dashboard</h1>
            <p class="mt-2 text-slate-500">Selamat datang kembali, {{ auth()->user()->nama }}.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.dashboard.kesenjangan') }}" class="inline-flex items-center gap-2 rounded-full border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                Dashboard kesenjangan
                <x-icon name="arrow-right" class="size-4" />
            </a>
            <a
                href="{{ route('admin.progress-sprint') }}"
                class="inline-flex items-center justify-center gap-2 rounded-full bg-linear-to-r from-blue-500 to-indigo-500 px-5 py-2.5 text-sm font-semibold text-white shadow-glow transition hover:-translate-y-0.5 hover:from-blue-600 hover:to-indigo-600 focus:ring-4 focus:ring-blue-100 focus:outline-none"
            >
                <x-icon name="clipboard-check" class="size-4" />
                Progress Sprint 1
            </a>
        </div>
    </div>

    <dl class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-dashboard.stat label="Beasiswa aktif" :value="$beasiswaAktif" keterangan="Program yang sedang dibuka" />
        <x-dashboard.stat label="Total pendaftar" :value="$totalPendaftar" keterangan="Pendaftaran yang sudah dikirim" />
        <x-dashboard.stat label="Rasio diterima" :value="$rasioDiterima === null ? '–' : number_format($rasioDiterima, 1, ',', '.').'%'" :keterangan="$totalDiterima.' penerima'" />
        <x-dashboard.stat label="Dokumen menunggu verifikasi" :value="$dokumenMenunggu" />
    </dl>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5" aria-labelledby="status-title">
            <h2 id="status-title" class="font-semibold">Pendaftar per status</h2>

            <div class="mt-4 space-y-4">
                @foreach ($perStatus as $label => $jumlah)
                    <x-dashboard.bar :label="$label" :persen="$totalPendaftar > 0 ? $jumlah / $totalPendaftar * 100 : 0" :nilai="$jumlah" />
                @endforeach
            </div>
        </section>

        <section class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow" aria-labelledby="deadline-title">
            <h2 id="deadline-title" class="border-b border-blue-100 p-5 font-semibold">Deadline terdekat</h2>

            <ul class="divide-y divide-blue-50">
                @forelse ($deadlineTerdekat as $program)
                    <li class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                        <div class="min-w-0">
                            <a href="{{ route('admin.program.show', $program) }}" class="font-medium hover:text-blue-600">{{ $program->judul }}</a>
                            <p class="text-slate-500">{{ $program->penyedia->nama_penyedia }} · {{ $program->pendaftaran_count }} pendaftar</p>
                        </div>
                        <span class="shrink-0 text-slate-700">{{ $program->deadline?->translatedFormat('j M Y') ?? 'Tanpa deadline' }}</span>
                    </li>
                @empty
                    <li class="px-5 py-10 text-center text-slate-500">Belum ada program yang dibuka.</li>
                @endforelse
            </ul>
        </section>
    </div>
</x-layouts.app>
