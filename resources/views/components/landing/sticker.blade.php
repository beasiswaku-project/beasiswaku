@props(['name'])

@php($id = 'stiker-'.$name)

{{-- Soft gradient stickers scattered around the landing page. --}}
<svg {{ $attributes->merge(['viewBox' => '0 0 64 64', 'aria-hidden' => 'true']) }} xmlns="http://www.w3.org/2000/svg">
    <defs>
        <linearGradient id="{{ $id }}" x1="0" y1="0" x2="1" y2="1">
            @switch($name)
                @case('coin')
                    <stop offset="0" stop-color="#fde68a" /><stop offset="1" stop-color="#f59e0b" />
                    @break
                @case('heart')
                    <stop offset="0" stop-color="#f9a8d4" /><stop offset="1" stop-color="#8b5cf6" />
                    @break
                @case('sparkle')
                    <stop offset="0" stop-color="#a5b4fc" /><stop offset="1" stop-color="#6366f1" />
                    @break
                @case('book')
                    <stop offset="0" stop-color="#7dd3fc" /><stop offset="1" stop-color="#2563eb" />
                    @break
                @default
                    <stop offset="0" stop-color="#bae6fd" /><stop offset="1" stop-color="#3b82f6" />
            @endswitch
        </linearGradient>
    </defs>

    @switch($name)
        @case('star')
            <path d="M32 4l7.6 17.2L58 23.4 44 36l4 19-16-9.6L16 55l4-19L6 23.4l18.4-2.2Z" fill="url(#{{ $id }})" stroke="#1e3a8a" stroke-width="2.5" stroke-linejoin="round" />
            @break
        @case('coin')
            <circle cx="32" cy="32" r="26" fill="url(#{{ $id }})" stroke="#1e3a8a" stroke-width="2.5" />
            <circle cx="32" cy="32" r="18" fill="none" stroke="#fff" stroke-opacity="0.7" stroke-width="2.5" stroke-dasharray="4 5" />
            <text x="32" y="40" text-anchor="middle" font-size="22" font-weight="900" fill="#1e3a8a" font-family="Inter, sans-serif">Rp</text>
            @break
        @case('book')
            <path d="M8 14c8-4 16-4 24 2 8-6 16-6 24-2v38c-8-4-16-4-24 2-8-6-16-6-24-2Z" fill="url(#{{ $id }})" stroke="#1e3a8a" stroke-width="2.5" stroke-linejoin="round" />
            <path d="M32 16v38" stroke="#1e3a8a" stroke-width="2.5" />
            <path d="M14 24c4-1 8-1 12 1M14 32c4-1 8-1 12 1M38 25c4-2 8-2 12-1M38 33c4-2 8-2 12-1" stroke="#fff" stroke-opacity="0.85" stroke-width="2.5" stroke-linecap="round" />
            @break
        @case('heart')
            <path d="M32 54S8 40 8 23a12 12 0 0 1 24-4 12 12 0 0 1 24 4c0 17-24 31-24 31Z" fill="url(#{{ $id }})" stroke="#1e3a8a" stroke-width="2.5" stroke-linejoin="round" />
            <path d="M18 22a6 6 0 0 1 6-5" stroke="#fff" stroke-width="3" stroke-linecap="round" fill="none" />
            @break
        @case('plane')
            <path d="M6 30 58 8 46 56 32 40Z" fill="#fff" stroke="#1e3a8a" stroke-width="2.5" stroke-linejoin="round" />
            <path d="M32 40 58 8 24 36l2 16Z" fill="url(#{{ $id }})" stroke="#1e3a8a" stroke-width="2.5" stroke-linejoin="round" />
            @break
        @case('sparkle')
            <path d="M32 4c2 16 12 26 28 28-16 2-26 12-28 28-2-16-12-26-28-28 16-2 26-12 28-28Z" fill="url(#{{ $id }})" stroke="#1e3a8a" stroke-width="2.5" stroke-linejoin="round" />
            @break
    @endswitch
</svg>
