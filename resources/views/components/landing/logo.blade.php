@props(['withText' => true])

{{-- BeasiswaKu logo: a tiny owl wearing a graduation cap, on the dashboard blue. --}}
<span {{ $attributes->class(['group inline-flex items-center gap-2.5']) }}>
    <span class="grid size-11 place-items-center rounded-2xl bg-linear-to-br from-blue-400 via-blue-500 to-indigo-600 shadow-glow transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110">
        <svg viewBox="0 0 48 48" class="size-9" aria-hidden="true">
            <path d="M24 6 42 13 24 20 6 13Z" fill="#1e3a8a" />
            <path d="M36 15v7" stroke="#fcd34d" stroke-width="2.5" stroke-linecap="round" />
            <circle cx="36" cy="23.5" r="2.5" fill="#fcd34d" />
            <circle cx="17" cy="29" r="7" fill="#fff" />
            <circle cx="31" cy="29" r="7" fill="#fff" />
            <circle cx="18" cy="29.5" r="3.2" fill="#172554" />
            <circle cx="30" cy="29.5" r="3.2" fill="#172554" />
            <path d="M21.5 36h5L24 40Z" fill="#fbbf24" />
        </svg>
    </span>

    @if ($withText)
        <span class="font-display text-2xl font-bold tracking-tight text-ink">
            Beasiswa<span class="bg-linear-to-r from-blue-500 to-indigo-500 bg-clip-text text-transparent">Ku</span>
        </span>
    @endif
</span>
