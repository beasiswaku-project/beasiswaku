@props(['program'])

@php
    $warnaKartu = ['bg-sky', 'bg-bubblegum', 'bg-mint'];
@endphp

<section id="program" class="scroll-mt-28 px-4 py-24">
    <div class="mx-auto max-w-6xl">
        <div class="flex flex-col items-center justify-between gap-6 text-center sm:flex-row sm:items-end sm:text-left" data-reveal>
            <div>
                <p class="inline-block rotate-2 rounded-full border-[3px] border-ink bg-sunny px-4 py-1 text-sm font-extrabold text-ink">Lagi dibuka</p>
                <h2 class="mt-5 text-4xl font-black tracking-tight text-ink sm:text-5xl">Beasiswa yang <span class="text-bubblegum">segera ditutup</span></h2>
            </div>
            <x-landing.button :href="route('beasiswa.index')" color="white">
                Lihat semua <x-icon name="arrow-right" class="size-5" />
            </x-landing.button>
        </div>

        @if ($program->isEmpty())
            <div class="mt-14 flex flex-col items-center gap-6 rounded-[2.5rem] border-[3px] border-dashed border-ink/40 bg-white/70 px-6 py-14 text-center" data-reveal>
                <x-landing.maskot class="w-32 animate-float" />
                <div>
                    <p class="text-2xl font-black text-ink">Belum ada beasiswa yang dibuka</p>
                    <p class="mt-2 font-medium text-ink/70">Daftar sekarang dan lengkapi profilmu, supaya kamu siap saat beasiswa baru dibuka.</p>
                </div>
            </div>
        @else
            <div class="mt-14 grid gap-8 md:grid-cols-3">
                @foreach ($program as $item)
                    <article class="group flex flex-col overflow-hidden rounded-[2rem] border-[3px] border-ink bg-white shadow-sticker transition duration-300 hover:-translate-y-2" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                        <div class="relative h-28 border-b-[3px] border-ink {{ $warnaKartu[$loop->index % 3] }}">
                            <span class="absolute top-4 left-4 rounded-full border-[3px] border-ink bg-white px-3 py-1 text-xs font-extrabold text-ink">{{ $item->kategori->nama_kategori }}</span>
                            <x-landing.sticker name="{{ ['book', 'star', 'coin'][$loop->index % 3] }}" class="absolute -bottom-7 right-5 size-14 transition duration-300 group-hover:-translate-y-2 group-hover:rotate-12" />
                        </div>

                        <div class="flex flex-1 flex-col p-6">
                            <h3 class="text-xl font-black text-ink">{{ $item->judul }}</h3>
                            <p class="mt-1 font-semibold text-ink/60">{{ $item->penyedia->nama_penyedia }}</p>

                            <dl class="mt-5 flex flex-wrap gap-2 text-sm font-bold text-ink">
                                <div class="rounded-full bg-cream px-3 py-1"><dt class="sr-only">Jenjang</dt><dd>{{ $item->jenjang->nama_jenjang }}</dd></div>
                                <div class="rounded-full bg-cream px-3 py-1"><dt class="sr-only">Kuota</dt><dd>Kuota {{ $item->kuota }}</dd></div>
                            </dl>

                            <div class="mt-auto flex items-center justify-between gap-3 pt-6">
                                @if ($item->deadline)
                                    @php($sisaHari = (int) today()->diffInDays($item->deadline))
                                    <p class="text-sm font-bold text-ink/70">
                                        <span @class(['rounded-full px-2.5 py-1 text-ink', 'bg-bubblegum/30' => $sisaHari <= 7, 'bg-sunny/50' => $sisaHari > 7])>
                                            {{ $sisaHari === 0 ? 'Hari terakhir!' : "Sisa {$sisaHari} hari" }}
                                        </span>
                                    </p>
                                @else
                                    <p class="text-sm font-bold text-ink/70">Tanpa batas waktu</p>
                                @endif

                                <a href="{{ route('beasiswa.show', $item) }}" class="grid size-11 place-items-center rounded-full border-[3px] border-ink bg-sunny transition group-hover:rotate-[-20deg]" aria-label="Lihat {{ $item->judul }}">
                                    <x-icon name="arrow-right" class="size-5 text-ink" />
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>
