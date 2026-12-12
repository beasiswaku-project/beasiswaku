@props(['kategori'])

@php
    $items = collect($kategori)->whenEmpty(fn ($items) => $items->merge([
        'Prestasi Akademik', 'Kurang Mampu', 'Afirmasi Daerah 3T', 'Riset', 'Kepemimpinan', 'Bidikmisi & KIP-K',
    ]));
@endphp

<div class="relative -rotate-2 bg-linear-to-r from-blue-600 via-indigo-500 to-sky-500 py-4 shadow-glow" aria-label="Kategori beasiswa">
    <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-24 bg-linear-to-r from-blue-600 to-transparent" aria-hidden="true"></div>
    <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-24 bg-linear-to-l from-sky-500 to-transparent" aria-hidden="true"></div>

    <div class="flex w-max animate-marquee gap-4 hover:[animation-play-state:paused]">
        @foreach ([false, true] as $duplikat)
            <ul class="flex gap-4" @if ($duplikat) aria-hidden="true" @endif>
                @foreach ($items as $nama)
                    <li class="flex items-center gap-4">
                        <span class="rounded-full border border-white/40 bg-white/15 px-5 py-1.5 font-semibold whitespace-nowrap text-white backdrop-blur">{{ $nama }}</span>
                        <svg viewBox="0 0 24 24" class="size-5 text-white/70" aria-hidden="true"><path d="M12 2c.8 6 4 9.2 10 10-6 .8-9.2 4-10 10-.8-6-4-9.2-10-10 6-.8 9.2-4 10-10Z" fill="currentColor" /></svg>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</div>
