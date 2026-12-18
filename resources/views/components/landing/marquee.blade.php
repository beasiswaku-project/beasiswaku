@props(['kategori'])

@php
    $items = collect($kategori)->whenEmpty(fn ($items) => $items->merge([
        'Prestasi Akademik', 'Kurang Mampu', 'Afirmasi Daerah 3T', 'Riset', 'Kepemimpinan', 'Bidikmisi & KIP-K',
    ]));
@endphp

<div class="relative overflow-hidden border-b border-blue-100 bg-white py-4" aria-label="Kategori beasiswa">
    <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-24 bg-linear-to-r from-white to-transparent" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-24 bg-linear-to-l from-white to-transparent" aria-hidden="true"></div>

    <div class="flex w-max animate-marquee hover:[animation-play-state:paused]">
        @foreach ([false, true] as $duplikat)
            <ul class="flex gap-3 pr-3" @if ($duplikat) aria-hidden="true" @endif>
                @foreach ($items as $nama)
                    <li class="rounded-full border border-blue-100 bg-blue-50 px-4 py-1.5 text-sm font-medium whitespace-nowrap text-blue-700">{{ $nama }}</li>
                @endforeach
            </ul>
        @endforeach
    </div>
</div>
