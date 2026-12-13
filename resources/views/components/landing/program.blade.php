@props(['program'])

@php
    $gradienKartu = ['from-sky-300 via-blue-400 to-blue-500', 'from-blue-300 via-indigo-400 to-indigo-500', 'from-indigo-300 via-violet-400 to-sky-400'];
@endphp

<section id="program" class="scroll-mt-28 px-4 py-24">
    <div class="mx-auto max-w-6xl">
        <div class="flex flex-col items-center justify-between gap-6 text-center sm:flex-row sm:items-end sm:text-left" data-reveal>
            <div>
                <p class="inline-block rounded-full bg-blue-100/80 px-4 py-1 text-sm font-semibold text-blue-700">Lagi dibuka</p>
                <h2 class="mt-5 text-4xl tracking-tight text-ink sm:text-5xl">Beasiswa yang <span class="text-gradient">segera ditutup</span></h2>
            </div>
            <x-landing.button :href="route('beasiswa.index')" variant="secondary">
                Lihat semua <x-icon name="arrow-right" class="size-5" />
            </x-landing.button>
        </div>

        @if ($program->isEmpty())
            <div class="glass mt-14 flex flex-col items-center gap-6 rounded-[2.5rem] px-6 py-14 text-center shadow-glow" data-reveal>
                <x-landing.maskot class="w-32 animate-float" />
                <div>
                    <p class="font-display text-2xl font-bold text-ink">Belum ada beasiswa yang dibuka</p>
                    <p class="mt-2 text-slate-600">Daftar sekarang dan lengkapi profilmu, supaya kamu siap saat beasiswa baru dibuka.</p>
                </div>
            </div>
        @else
            <div class="mt-14 grid gap-8 md:grid-cols-3">
                @foreach ($program as $item)
                    <article class="card-3d group flex flex-col rounded-[2rem]" data-tilt data-tilt-max="6" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                        <div class="relative h-28 rounded-t-[2rem] bg-linear-to-br {{ $gradienKartu[$loop->index % 3] }}">
                            <div class="absolute inset-x-0 bottom-0 h-12 bg-linear-to-t from-white/70 to-transparent" aria-hidden="true"></div>
                            <span class="absolute top-4 left-4 rounded-full border border-white/50 bg-white/30 px-3 py-1 text-xs font-semibold text-white backdrop-blur">{{ $item->kategori->nama_kategori }}</span>
                            <x-landing.sticker name="{{ ['book', 'star', 'coin'][$loop->index % 3] }}" class="absolute -bottom-6 right-5 size-14 drop-shadow transition duration-300 group-hover:rotate-12" data-depth style="--depth: 60" />
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-xl text-ink" data-depth style="--depth: 24">{{ $item->judul }}</h3>
                            <p class="mt-1 text-slate-500">{{ $item->penyedia->nama_penyedia }}</p>

                            <dl class="mt-5 flex flex-wrap gap-2 text-sm font-medium text-blue-700">
                                <div class="rounded-full bg-blue-50 px-3 py-1"><dt class="sr-only">Jenjang</dt><dd>{{ $item->jenjang->nama_jenjang }}</dd></div>
                                <div class="rounded-full bg-blue-50 px-3 py-1"><dt class="sr-only">Kuota</dt><dd>Kuota {{ $item->kuota }}</dd></div>
                            </dl>

                            <div class="mt-auto flex items-center justify-between gap-3 pt-6">
                                @if ($item->deadline)
                                    @php($sisaHari = (int) today()->diffInDays($item->deadline))
                                    <p class="text-sm font-semibold">
                                        <span @class(['rounded-full px-2.5 py-1', 'bg-rose-50 text-rose-600' => $sisaHari <= 7, 'bg-indigo-50 text-indigo-600' => $sisaHari > 7])>
                                            {{ $sisaHari === 0 ? 'Hari terakhir!' : "Sisa {$sisaHari} hari" }}
                                        </span>
                                    </p>
                                @else
                                    <p class="text-sm font-semibold text-slate-500">Tanpa batas waktu</p>
                                @endif

                                <a href="{{ route('beasiswa.show', $item) }}" class="grid size-11 place-items-center rounded-full bg-linear-to-br from-blue-500 to-indigo-500 text-white shadow-glow transition group-hover:rotate-[-20deg]" data-depth style="--depth: 40" aria-label="Lihat {{ $item->judul }}">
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
