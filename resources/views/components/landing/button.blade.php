@props([
    'href',
    'variant' => 'primary',
])

@php
    $gaya = [
        'primary' => 'bg-blue-600 text-white hover:bg-blue-700',
        'secondary' => 'border border-blue-200 bg-white text-blue-700 hover:bg-blue-50',
    ][$variant];
@endphp

<a href="{{ $href }}" {{ $attributes->class([
    'inline-flex items-center justify-center gap-2 rounded-xl px-6 py-3 font-semibold transition-colors',
    'focus-visible:outline-4 focus-visible:outline-offset-4 focus-visible:outline-blue-300',
    $gaya,
]) }}>
    {{ $slot }}
</a>
