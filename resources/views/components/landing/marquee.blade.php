@props(['kategori'])

@php
    $items = collect($kategori)->whenEmpty(fn ($items) => $items->merge([
        'Prestasi Akademik', 'Kurang Mampu', 'Afirmasi Daerah 3T', 'Riset', 'Kepemimpinan', 'Bidikmisi & KIP-K',
    ]));
    $warna = ['bg-sunny', 'bg-mint', 'bg-sky', 'bg-bubblegum', 'bg-tangerine', 'bg-white'];
@endphp

<div class="relative -rotate-2 border-y-[3px] border-ink bg-grape py-4" aria-label="Kategori beasiswa">
    <div class="flex w-max animate-marquee gap-4 hover:[animation-play-state:paused]">
        @foreach ([false, true] as $duplikat)
            <ul class="flex gap-4" @if ($duplikat) aria-hidden="true" @endif>
                @foreach ($items as $nama)
                    <li class="flex items-center gap-4">
                        <span class="rounded-full border-[3px] border-ink px-5 py-1.5 font-extrabold whitespace-nowrap text-ink {{ $warna[$loop->index % count($warna)] }}">{{ $nama }}</span>
                        <x-landing.sticker name="sparkle" class="size-6" />
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</div>
