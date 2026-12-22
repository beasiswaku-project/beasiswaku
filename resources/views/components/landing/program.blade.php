@props(['program'])

<section id="program" class="scroll-mt-16 px-4 py-20 sm:px-6">
    <div class="mx-auto max-w-6xl">
        <div class="flex flex-col items-center justify-between gap-6 text-center sm:flex-row sm:items-end sm:text-left" data-reveal>
            <div>
                <p class="text-sm font-semibold text-blue-600">Lagi dibuka</p>
                <h2 class="mt-2 text-3xl tracking-tight text-ink sm:text-4xl">Beasiswa yang <span class="text-blue-600">segera ditutup</span></h2>
            </div>
            <x-landing.button :href="route('beasiswa.index')" variant="secondary">
                Lihat semua <x-icon name="arrow-right" class="size-5" />
            </x-landing.button>
        </div>

        @if ($program->isEmpty())
            <div class="card mt-10 flex flex-col items-center gap-6 rounded-2xl px-6 py-12 text-center" data-reveal>
                <x-landing.maskot class="w-32 animate-float" />
                <div>
                    <p class="font-display text-2xl font-bold text-ink">Belum ada beasiswa yang dibuka</p>
                    <p class="mt-2 text-slate-600">Daftar sekarang dan lengkapi profilmu, supaya kamu siap saat beasiswa baru dibuka.</p>
                </div>
            </div>
        @else
            <div class="mt-10 grid gap-5 md:grid-cols-3">
                @foreach ($program as $item)
                    <article class="card flex flex-col rounded-2xl" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                        <div class="flex flex-1 flex-col p-6">
                            <p class="w-fit rounded-full border border-blue-100 px-3 py-1 text-xs font-medium text-slate-600">{{ $item->kategori->nama_kategori }}</p>
                            <h3 class="mt-4 text-xl text-ink">{{ $item->judul }}</h3>
                            <p class="mt-1 text-slate-500">{{ $item->penyedia->nama_penyedia }}</p>

                            <dl class="mt-5 flex flex-wrap gap-2 text-sm font-medium text-blue-700">
                                <div class="rounded-full bg-blue-50 px-3 py-1"><dt class="sr-only">Jenjang</dt><dd>{{ $item->jenjang->nama_jenjang }}</dd></div>
                                <div class="rounded-full bg-blue-50 px-3 py-1"><dt class="sr-only">Kuota</dt><dd>Kuota {{ $item->kuota }}</dd></div>
                            </dl>

                            <div class="mt-auto flex items-center justify-between gap-3 pt-6">
                                @if ($item->deadline)
                                    @php($sisaHari = (int) today()->diffInDays($item->deadline))
                                    <p class="text-sm font-semibold">
                                        <span @class(['rounded-full px-2.5 py-1', 'bg-blue-100 text-blue-800' => $sisaHari <= 7, 'bg-slate-100 text-slate-600' => $sisaHari > 7])>
                                            {{ $sisaHari === 0 ? 'Hari terakhir!' : "Sisa {$sisaHari} hari" }}
                                        </span>
                                    </p>
                                @else
                                    <p class="text-sm font-semibold text-slate-500">Tanpa batas waktu</p>
                                @endif

                                <a href="{{ route('beasiswa.show', $item) }}" class="grid size-11 place-items-center rounded-xl bg-blue-100 text-blue-700 transition hover:bg-blue-200" aria-label="Lihat {{ $item->judul }}">
                                    <x-icon name="arrow-right" class="size-5" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
