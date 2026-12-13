@props([
    'href',
    'variant' => 'primary',
])

@php
    $gaya = [
        'primary' => 'btn-3d bg-linear-to-r from-blue-500 via-blue-600 to-indigo-500 bg-[length:200%_100%] bg-left text-white hover:bg-right',
        'secondary' => 'glass text-blue-700 shadow-glow hover:bg-white',
        'light' => 'bg-white/90 text-blue-700 shadow-lg shadow-blue-900/20 hover:bg-white',
    ][$variant];
@endphp

<a href="{{ $href }}" {{ $attributes->class([
    'inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 font-bold transition-all duration-500',
    $variant === 'primary' ? '' : 'hover:-translate-y-0.5 hover:scale-[1.03] active:translate-y-0 active:scale-100',
    'focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-blue-300',
    $gaya,
]) }}>
    {{ $slot }}
</a>
