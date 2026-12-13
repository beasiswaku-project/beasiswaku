@props(['statistik'])

@php
    $kartu = [
        ['angka' => $statistik['program'], 'label' => 'Beasiswa sedang dibuka', 'sticker' => 'star'],
        ['angka' => $statistik['kuota'], 'label' => 'Kuota penerima tersedia', 'sticker' => 'heart'],
        ['angka' => $statistik['penyedia'], 'label' => 'Penyedia beasiswa', 'sticker' => 'coin'],
    ];
@endphp

<section class="px-4" aria-label="Statistik BeasiswaKu">
    <div class="relative mx-auto grid max-w-5xl gap-6 overflow-hidden rounded-[2.5rem] bg-linear-to-br from-blue-600 via-indigo-600 to-sky-500 p-6 shadow-glow sm:grid-cols-3 sm:p-8">
        <div class="pointer-events-none absolute -top-24 -left-10 size-72 animate-blob bg-sky-300/40 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-10 -bottom-24 size-72 animate-blob bg-violet-400/40 blur-3xl [animation-delay:-7s]" aria-hidden="true"></div>

        @foreach ($kartu as $item)
            <div class="relative rounded-[2rem] border border-white/30 bg-white/15 p-6 text-center text-white shadow-2xl shadow-clay-950/20 backdrop-blur-md" data-tilt data-tilt-max="12" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                <x-landing.sticker :name="$item['sticker']" class="absolute -top-3 -right-2 size-10" data-depth style="--depth: 56" />
                <p class="font-display text-5xl font-bold tracking-tight tabular-nums [text-shadow:0_6px_0_rgb(107_52_35/0.35)]" data-depth style="--depth: 36" data-count="{{ $item['angka'] }}">{{ number_format($item['angka'], 0, ',', '.') }}</p>
                <p class="mt-2 font-medium text-blue-50">{{ $item['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
