@props([
    'href',
    'color' => 'sunny',
])

@php
    $warna = [
        'sunny' => 'bg-sunny text-ink',
        'bubblegum' => 'bg-bubblegum text-white',
        'mint' => 'bg-mint text-ink',
        'white' => 'bg-white text-ink',
    ][$color];
@endphp

<a href="{{ $href }}" {{ $attributes->class([
    'inline-flex items-center justify-center gap-2 rounded-full border-[3px] border-ink px-6 py-3 font-extrabold shadow-sticker transition-all duration-200',
    'hover:-translate-y-0.5 hover:shadow-[0_8px_0_0_var(--color-ink)] active:translate-y-1 active:shadow-[0_2px_0_0_var(--color-ink)]',
    'focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-grape',
    $warna,
]) }}>
    {{ $slot }}
</a>
