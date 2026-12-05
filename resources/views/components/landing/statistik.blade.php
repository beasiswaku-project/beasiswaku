@props(['statistik'])

@php
    $kartu = [
        ['angka' => $statistik['program'], 'label' => 'Beasiswa sedang dibuka', 'warna' => 'bg-sunny', 'sticker' => 'star'],
        ['angka' => $statistik['kuota'], 'label' => 'Kuota penerima tersedia', 'warna' => 'bg-mint', 'sticker' => 'heart'],
        ['angka' => $statistik['penyedia'], 'label' => 'Penyedia beasiswa', 'warna' => 'bg-sky', 'sticker' => 'coin'],
    ];
@endphp

<section class="px-4" aria-label="Statistik BeasiswaKu">
    <div class="mx-auto grid max-w-5xl gap-6 rounded-[2.5rem] border-[3px] border-ink bg-ink p-6 shadow-[0_10px_0_0_var(--color-grape)] sm:grid-cols-3 sm:p-8">
        @foreach ($kartu as $item)
            <div class="relative rounded-[2rem] border-[3px] border-ink p-6 text-center {{ $item['warna'] }}" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                <x-landing.sticker :name="$item['sticker']" class="absolute -top-5 -right-3 size-11 animate-wiggle" />
                <p class="text-5xl font-black tracking-tight text-ink tabular-nums" data-count="{{ $item['angka'] }}">{{ number_format($item['angka'], 0, ',', '.') }}</p>
                <p class="mt-2 font-bold text-ink/80">{{ $item['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
