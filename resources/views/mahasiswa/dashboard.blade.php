<x-layouts.app title="Dashboard" :breadcrumbs="['Mahasiswa', 'Dashboard']">
    {{-- Welcome banner with a small WebGL scene of floating study objects on the right. --}}
    <section class="relative overflow-hidden rounded-[2rem] bg-linear-to-br from-blue-500 via-indigo-500 to-blue-700 px-6 py-8 text-white shadow-glow sm:px-8">
        <div class="absolute inset-y-0 right-0 hidden w-1/2 md:block">
            <div class="scene-3d" data-scene="ambient" data-scene-seed="42" data-scene-distance="11"></div>
        </div>
        <div class="pointer-events-none absolute -bottom-24 -left-10 size-72 animate-blob bg-sky-300/40 blur-3xl" aria-hidden="true"></div>

        <div class="relative max-w-xl">
            <h1 class="font-display text-3xl font-bold tracking-tight">Halo, {{ auth()->user()->nama }}</h1>
            <p class="mt-2 text-blue-50">
                @if ($profil?->isLengkap())
                    Berikut ringkasan beasiswa dan langkah berikutnya untukmu.
                @else
                    Lengkapi profilmu untuk mendapatkan rekomendasi beasiswa yang sesuai.
                @endif
            </p>
            <a href="{{ route($profil?->isLengkap() ? 'mahasiswa.pencocokan' : 'mahasiswa.profil.show') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-white px-5 py-2.5 text-sm font-semibold text-blue-700 shadow-[0_4px_0_var(--color-clay-200)] transition hover:-translate-y-0.5">
                {{ $profil?->isLengkap() ? 'Lihat beasiswa yang cocok' : 'Lengkapi profil' }}
                <x-icon name="arrow-right" class="size-4" />
            </a>
        </div>
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="space-y-6 lg:col-span-2">
            <section class="card-3d rounded-3xl p-5" aria-labelledby="rekomendasi-title">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="rekomendasi-title" class="font-semibold">Beasiswa yang cocok</h2>
                    <a href="{{ route('mahasiswa.pencocokan') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat semua</a>
                </div>

                <ul class="mt-4 divide-y divide-blue-50">
                    @forelse ($rekomendasi as $hasil)
                        <li class="flex items-center justify-between gap-4 py-3 text-sm">
                            <div class="min-w-0">
                                <a href="{{ route('beasiswa.show', $hasil['program']) }}" class="font-medium hover:text-blue-600">{{ $hasil['program']->judul }}</a>
                                <p class="text-slate-500">{{ $hasil['program']->penyedia->nama_penyedia }}</p>
                            </div>
                            <span class="shrink-0 rounded-md bg-blue-50 px-2 py-0.5 text-xs font-medium text-blue-700">
                                {{ $hasil['persentase'] === null ? 'Terbuka umum' : $hasil['persentase'].'% cocok' }}
                            </span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-slate-500">
                            {{ $profil ? 'Belum ada beasiswa terbuka yang cocok dengan profilmu.' : 'Isi profil untuk melihat rekomendasi.' }}
                        </li>
                    @endforelse
                </ul>
            </section>

            <section class="overflow-hidden card-3d rounded-3xl" aria-labelledby="pendaftaran-title">
                <div class="flex items-center justify-between gap-4 border-b border-blue-100 p-5">
                    <h2 id="pendaftaran-title" class="font-semibold">Status pendaftaran</h2>
                    <a href="{{ route('mahasiswa.pendaftaran.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Semua pendaftaran</a>
                </div>

                <ul class="divide-y divide-blue-50">
                    @forelse ($profil?->pendaftaran ?? [] as $item)
                        <li class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                            <div class="min-w-0">
                                <a href="{{ route('mahasiswa.pendaftaran.show', $item) }}" class="font-medium hover:text-blue-600">{{ $item->program->judul }}</a>
                                <p class="text-slate-500">{{ $item->program->penyedia->nama_penyedia }}</p>
                            </div>
                            <x-pendaftaran.status-badge :pendaftaran="$item" />
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-slate-500">Kamu belum mendaftar beasiswa.</li>
                    @endforelse
                </ul>
            </section>

            @if ($profil?->penerima->isNotEmpty())
                <section class="overflow-hidden card-3d rounded-3xl" aria-labelledby="laporan-title">
                    <div class="flex items-center justify-between gap-4 border-b border-blue-100 p-5">
                        <h2 id="laporan-title" class="font-semibold">Laporan studi</h2>
                        <a href="{{ route('mahasiswa.laporan-studi.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Kelola laporan</a>
                    </div>

                    <ul class="divide-y divide-blue-50">
                        @foreach ($profil->penerima as $penerima)
                            @php($terakhir = $penerima->laporanStudi->first())
                            <li class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium">{{ $penerima->pendaftaran->program->judul }}</p>
                                    <p class="text-slate-500">{{ $terakhir ? "Laporan terakhir: semester {$terakhir->semester}" : 'Belum ada laporan' }}</p>
                                </div>
                                @if ($terakhir)
                                    <x-laporan-studi.status-badge :laporan="$terakhir" />
                                @else
                                    <x-penerima.status-badge :penerima="$penerima" />
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>

        <div class="space-y-6">
            <x-profil.kelengkapan :profil="$profil" />

            <section class="card-3d rounded-3xl p-5" aria-labelledby="skor-title">
                <h2 id="skor-title" class="font-semibold">Pratinjau skor ekonomi</h2>
                <p class="mt-3 font-display text-4xl font-bold text-blue-600 tabular-nums [text-shadow:0_3px_0_var(--color-clay-100)]">{{ $skorEkonomi === null ? '–' : number_format($skorEkonomi, 2, ',', '.') }}<span class="text-base font-normal text-slate-500"> / 100</span></p>
                <p class="mt-2 text-sm text-slate-500">Gambaran dari profil saat ini. Skor resmi dihitung dari data saat pendaftaran dikirim dan bukti KIP-K/DTSEN yang terverifikasi.</p>
            </section>

            <section class="card-3d rounded-3xl p-5" aria-labelledby="deadline-title">
                <h2 id="deadline-title" class="font-semibold">Deadline terdekat</h2>
                <ul class="mt-3 space-y-3 text-sm">
                    @forelse ($deadlineTerdekat as $program)
                        <li>
                            <a href="{{ route('beasiswa.show', $program) }}" class="font-medium hover:text-blue-600">{{ $program->judul }}</a>
                            <p class="text-slate-500">{{ $program->deadline->translatedFormat('j F Y') }} · {{ $program->deadline->diffForHumans() }}</p>
                        </li>
                    @empty
                        <li class="text-slate-500">Tidak ada deadline dari beasiswa yang cocok.</li>
                    @endforelse
                </ul>
            </section>

            <section class="card-3d rounded-3xl p-5" aria-labelledby="pengumuman-title">
                <div class="flex items-center justify-between gap-4">
                    <h2 id="pengumuman-title" class="font-semibold">Pengumuman terbaru</h2>
                    <a href="{{ route('pengumuman.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Semua</a>
                </div>
                <ul class="mt-3 space-y-3 text-sm">
                    @forelse ($pengumuman as $item)
                        <li>
                            <p class="font-medium">{{ $item->judul }}</p>
                            <p class="text-slate-500">{{ $item->tgl_terbit->translatedFormat('j M Y') }}{{ $item->program ? ' · '.$item->program->judul : '' }}</p>
                            <p class="mt-1 line-clamp-2 text-slate-600">{{ $item->isi }}</p>
                        </li>
                    @empty
                        <li class="text-slate-500">Belum ada pengumuman.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
</x-layouts.app>
