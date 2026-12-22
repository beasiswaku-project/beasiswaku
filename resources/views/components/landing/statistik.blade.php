@props(['statistik'])

@php
    $kartu = [
        ['angka' => $statistik['program'], 'label' => 'Beasiswa sedang dibuka'],
        ['angka' => $statistik['kuota'], 'label' => 'Kuota penerima tersedia'],
        ['angka' => $statistik['penyedia'], 'label' => 'Penyedia beasiswa'],
    ];
@endphp

<section class="px-4 sm:px-6" aria-label="Statistik BeasiswaKu">
    <div class="mx-auto grid max-w-6xl divide-y divide-blue-100 rounded-2xl border border-blue-100 bg-blue-50 sm:grid-cols-3 sm:divide-x sm:divide-y-0">
        @foreach ($kartu as $item)
            <div class="px-6 py-8 text-center">
                <p class="font-display text-4xl font-bold tracking-tight text-blue-700 tabular-nums" data-count="{{ $item['angka'] }}">{{ number_format($item['angka'], 0, ',', '.') }}</p>
                <p class="mt-1 text-slate-600">{{ $item['label'] }}</p>
            </div>
        @endforeach
    </div>
</section>
