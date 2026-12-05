@props(['withText' => true])

{{-- BeasiswaKu logo: a tiny owl wearing a graduation cap. --}}
<span {{ $attributes->class(['group inline-flex items-center gap-2.5']) }}>
    <span class="grid size-11 place-items-center rounded-2xl border-[3px] border-ink bg-grape shadow-[0_4px_0_0_var(--color-ink)] transition-transform duration-300 group-hover:-rotate-6 group-hover:scale-110">
        <svg viewBox="0 0 48 48" class="size-9" aria-hidden="true">
            <path d="M24 6 42 13 24 20 6 13Z" fill="var(--color-ink)" />
            <path d="M36 15v7" stroke="var(--color-sunny)" stroke-width="2.5" stroke-linecap="round" />
            <circle cx="36" cy="23.5" r="2.5" fill="var(--color-sunny)" />
            <circle cx="17" cy="29" r="7" fill="#fff" />
            <circle cx="31" cy="29" r="7" fill="#fff" />
            <circle cx="18" cy="29.5" r="3.2" fill="var(--color-ink)" />
            <circle cx="30" cy="29.5" r="3.2" fill="var(--color-ink)" />
            <path d="M21.5 36h5L24 40Z" fill="var(--color-tangerine)" />
        </svg>
    </span>

    @if ($withText)
        <span class="font-display text-2xl font-bold tracking-tight text-ink">
            Beasiswa<span class="text-bubblegum">Ku</span>
        </span>
    @endif
</span>
