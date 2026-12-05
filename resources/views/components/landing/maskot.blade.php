{{-- "Uli", the BeasiswaKu owl mascot: blinks, waves, and swings its tassel. --}}
<svg {{ $attributes->merge(['viewBox' => '0 0 240 260', 'role' => 'img']) }} xmlns="http://www.w3.org/2000/svg">
    <title>Uli, maskot burung hantu BeasiswaKu</title>

    <ellipse cx="120" cy="248" rx="70" ry="9" fill="var(--color-ink)" opacity="0.12" />

    {{-- Feet --}}
    <ellipse cx="96" cy="236" rx="16" ry="9" fill="var(--color-tangerine)" stroke="var(--color-ink)" stroke-width="5" />
    <ellipse cx="144" cy="236" rx="16" ry="9" fill="var(--color-tangerine)" stroke="var(--color-ink)" stroke-width="5" />

    {{-- Left wing (still) --}}
    <path d="M42 140c-22 18-24 52-6 72 10-10 22-34 20-64Z" fill="#7c3aed" stroke="var(--color-ink)" stroke-width="5" stroke-linejoin="round" />

    {{-- Right wing (waving) --}}
    <g class="animate-wave" style="transform-box: view-box; transform-origin: 196px 150px">
        <path d="M196 150c26-10 40-42 32-66-14 4-34 26-40 56Z" fill="#7c3aed" stroke="var(--color-ink)" stroke-width="5" stroke-linejoin="round" />
    </g>

    {{-- Body and belly --}}
    <ellipse cx="120" cy="150" rx="84" ry="88" fill="var(--color-grape)" stroke="var(--color-ink)" stroke-width="5" />
    <ellipse cx="120" cy="178" rx="52" ry="54" fill="#ede9fe" />
    <path d="M100 170q6 6 12 0M128 170q6 6 12 0M114 190q6 6 12 0M100 208q6 6 12 0M128 208q6 6 12 0" fill="none" stroke="#c4b5fd" stroke-width="4" stroke-linecap="round" />

    {{-- Cheeks --}}
    <ellipse cx="66" cy="152" rx="12" ry="7" fill="var(--color-bubblegum)" opacity="0.55" />
    <ellipse cx="174" cy="152" rx="12" ry="7" fill="var(--color-bubblegum)" opacity="0.55" />

    {{-- Eyes (blinking) --}}
    <g class="animate-blink" style="transform-box: fill-box; transform-origin: center">
        <circle cx="88" cy="118" r="27" fill="#fff" stroke="var(--color-ink)" stroke-width="5" />
        <circle cx="152" cy="118" r="27" fill="#fff" stroke="var(--color-ink)" stroke-width="5" />
        <circle cx="93" cy="121" r="12" fill="var(--color-ink)" />
        <circle cx="147" cy="121" r="12" fill="var(--color-ink)" />
        <circle cx="97" cy="116" r="4" fill="#fff" />
        <circle cx="151" cy="116" r="4" fill="#fff" />
    </g>

    {{-- Beak --}}
    <path d="M110 144h20l-10 14Z" fill="var(--color-tangerine)" stroke="var(--color-ink)" stroke-width="4" stroke-linejoin="round" />

    {{-- Graduation cap with swinging tassel --}}
    <path d="M78 62c0 14 84 14 84 0v-14H78Z" fill="#312e81" stroke="var(--color-ink)" stroke-width="5" stroke-linejoin="round" />
    <path d="M120 18 200 46 120 74 40 46Z" fill="var(--color-ink)" stroke="var(--color-ink)" stroke-width="5" stroke-linejoin="round" />
    <circle cx="120" cy="46" r="6" fill="var(--color-sunny)" />
    <g class="animate-wiggle" style="transform-box: view-box; transform-origin: 120px 46px">
        <path d="M120 46 178 58v34" fill="none" stroke="var(--color-sunny)" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M171 92h14l-3 18h-8Z" fill="var(--color-sunny)" stroke="var(--color-ink)" stroke-width="3" stroke-linejoin="round" />
    </g>
</svg>
