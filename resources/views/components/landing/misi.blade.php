@php
    $poin = [
        'Wilayah 3T mendapat skor prioritas tambahan.',
        'Skor kebutuhan ekonomi dihitung dengan rumus yang sama untuk semua.',
        'Dashboard kesenjangan memantau apakah beasiswa sampai ke yang paling membutuhkan.',
    ];
@endphp

<section class="px-4 py-24">
    <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[3rem] border-[3px] border-ink bg-bubblegum px-6 py-14 shadow-[0_10px_0_0_var(--color-ink)] sm:px-14" data-reveal>
        <div class="pointer-events-none absolute -top-20 -right-20 size-72 animate-blob bg-sunny/60" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 size-64 animate-blob bg-grape/40 [animation-delay:-6s]" aria-hidden="true"></div>

        <div class="relative grid items-center gap-12 lg:grid-cols-[auto_1fr]">
            <div class="mx-auto grid size-48 rotate-[-8deg] animate-float place-items-center rounded-[2.5rem] border-[3px] border-ink bg-white shadow-sticker">
                <div class="text-center">
                    <p class="text-sm font-extrabold tracking-widest text-ink/60">SDG</p>
                    <p class="text-7xl leading-none font-black text-bubblegum">10</p>
                    <p class="mt-1 flex justify-center gap-1" aria-hidden="true">
                        <span class="h-2 w-10 rounded-full bg-ink"></span>
                    </p>
                    <p class="mt-1 flex justify-center" aria-hidden="true">
                        <span class="h-2 w-10 rounded-full bg-ink"></span>
                    </p>
                </div>
            </div>

            <div class="text-white">
                <h2 class="text-4xl font-black tracking-tight sm:text-5xl">Kesempatan kuliah bukan soal isi dompet atau kode pos.</h2>
                <p class="mt-5 max-w-2xl text-lg font-semibold text-white/90">
                    BeasiswaKu mendukung SDG 10, Mengurangi Kesenjangan, supaya mahasiswa dari keluarga kurang mampu
                    dan daerah tertinggal punya peluang yang sama.
                </p>

                <ul class="mt-8 grid gap-3">
                    @foreach ($poin as $item)
                        <li class="flex items-start gap-3 rounded-2xl border-[3px] border-ink bg-white px-4 py-3 font-bold text-ink">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-mint"><x-icon name="check" class="size-4 text-ink" /></span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
