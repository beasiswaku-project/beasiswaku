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
            {{-- SDG 10 as a slowly turning cube; hover pauses it so each face can be read. --}}
            <div class="mx-auto size-48 [perspective:900px]">
                <p class="sr-only">SDG 10, Mengurangi Kesenjangan</p>
                <div class="cube size-full" aria-hidden="true">
                    @foreach ([['SDG', '10'], ['Akses', 'Setara'], ['3T', 'Prioritas'], ['Skor', 'Adil'], ['', ''], ['', '']] as [$atas, $bawah])
                        <div class="rounded-[2rem] border border-white/40 text-center text-white bg-linear-to-br from-white/30 to-white/10 shadow-2xl shadow-clay-950/30">
                            @if ($atas)
                                <div>
                                    <p class="text-sm font-semibold tracking-widest text-blue-100 uppercase">{{ $atas }}</p>
                                    <p @class(['font-display leading-none font-bold', 'text-7xl' => $loop->first, 'mt-1 text-4xl' => ! $loop->first])>{{ $bawah }}</p>
                                </div>
                            @endif
                        </div>
                    @endforeach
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
