@php
    $poin = [
        'Wilayah 3T mendapat skor prioritas tambahan.',
        'Skor kebutuhan ekonomi dihitung dengan rumus yang sama untuk semua.',
        'Dashboard kesenjangan memantau apakah beasiswa sampai ke yang paling membutuhkan.',
    ];
@endphp

<section class="px-4 pt-20 sm:px-6">
    <div class="mx-auto grid max-w-6xl gap-10 rounded-2xl border border-blue-100 bg-blue-50 p-6 sm:p-10 lg:grid-cols-2 lg:items-center" data-reveal>
        <div>
            <p class="text-sm font-semibold text-blue-600">SDG 10, Mengurangi Kesenjangan</p>
            <h2 class="mt-2 text-3xl tracking-tight text-ink sm:text-4xl">Kesempatan kuliah bukan soal isi dompet atau kode pos.</h2>
            <p class="mt-4 text-lg text-slate-600">
                BeasiswaKu mendukung SDG 10, Mengurangi Kesenjangan, supaya mahasiswa dari keluarga kurang mampu
                dan daerah tertinggal punya peluang yang sama.
            </p>
        </div>

        <ul class="grid gap-3">
            @foreach ($poin as $item)
                <li class="flex items-start gap-3 rounded-xl border border-blue-100 bg-white p-4 text-slate-700">
                    <span class="grid size-6 shrink-0 place-items-center rounded-full bg-blue-100 text-blue-700"><x-icon name="check" class="size-4" /></span>
                    {{ $item }}
                </li>
            @endforeach
        </ul>
    </div>
</section>
