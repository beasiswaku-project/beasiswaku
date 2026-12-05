@php
    $poin = [
        'Wilayah 3T mendapat skor prioritas tambahan.',
        'Skor kebutuhan ekonomi dihitung dengan rumus yang sama untuk semua.',
        'Dashboard kesenjangan memantau apakah beasiswa sampai ke yang paling membutuhkan.',
    ];
@endphp

<section class="px-4 py-24">
    <div class="relative mx-auto max-w-6xl overflow-hidden rounded-[3rem] bg-linear-to-br from-indigo-600 via-blue-600 to-sky-500 px-6 py-14 shadow-glow sm:px-14" data-reveal>
        <div class="pointer-events-none absolute -top-20 -right-20 size-80 animate-blob bg-sky-300/50 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-16 size-72 animate-blob bg-violet-400/50 blur-3xl [animation-delay:-6s]" aria-hidden="true"></div>

        <div class="relative grid items-center gap-12 lg:grid-cols-[auto_1fr]">
            <div class="mx-auto grid size-48 rotate-[-8deg] animate-float place-items-center rounded-[2.5rem] border border-white/40 bg-white/20 shadow-2xl shadow-indigo-900/30 backdrop-blur-md">
                <div class="text-center text-white">
                    <p class="text-sm font-semibold tracking-widest text-blue-100">SDG</p>
                    <p class="font-display text-7xl leading-none font-bold">10</p>
                    <p class="mt-2 flex flex-col items-center gap-1.5" aria-hidden="true">
                        <span class="h-2 w-10 rounded-full bg-white/80"></span>
                        <span class="h-2 w-10 rounded-full bg-white/80"></span>
                    </p>
                </div>
            </div>

            <div class="text-white">
                <h2 class="text-4xl tracking-tight sm:text-5xl">Kesempatan kuliah bukan soal isi dompet atau kode pos.</h2>
                <p class="mt-5 max-w-2xl text-lg text-blue-50">
                    BeasiswaKu mendukung SDG 10, Mengurangi Kesenjangan, supaya mahasiswa dari keluarga kurang mampu
                    dan daerah tertinggal punya peluang yang sama.
                </p>

                <ul class="mt-8 grid gap-3">
                    @foreach ($poin as $item)
                        <li class="flex items-start gap-3 rounded-2xl border border-white/30 bg-white/15 px-4 py-3 font-medium backdrop-blur">
                            <span class="grid size-7 shrink-0 place-items-center rounded-full bg-white text-blue-600"><x-icon name="check" class="size-4" /></span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
