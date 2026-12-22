@props(['withText' => true])

{{-- BeasiswaKu logo: a tiny owl wearing a graduation cap, on the dashboard blue. --}}
<span {{ $attributes->class(['inline-flex items-center gap-2.5']) }}>
    <span class="grid size-10 place-items-center rounded-xl bg-blue-400">
        <svg viewBox="0 0 48 48" class="size-8" aria-hidden="true">
            <path d="M24 6 42 13 24 20 6 13Z" fill="#2b4a82" />
            <path d="M36 15v7" stroke="#cfe0fa" stroke-width="2.5" stroke-linecap="round" />
            <circle cx="36" cy="23.5" r="2.5" fill="#cfe0fa" />
            <circle cx="17" cy="29" r="7" fill="#fff" />
            <circle cx="31" cy="29" r="7" fill="#fff" />
            <circle cx="18" cy="29.5" r="3.2" fill="#18284a" />
            <circle cx="30" cy="29.5" r="3.2" fill="#18284a" />
            <path d="M21.5 36h5L24 40Z" fill="#7ba6e8" />
        </svg>
    </span>

    @if ($withText)
        <span class="font-display text-xl font-bold tracking-tight text-ink">
            Beasiswa<span class="text-blue-600">Ku</span>
        </span>
    @endif
</span>
