{{-- "Uli", the BeasiswaKu owl mascot: blinks, waves, and swings its tassel. --}}
<svg {{ $attributes->merge(['viewBox' => '0 0 240 260', 'role' => 'img']) }} xmlns="http://www.w3.org/2000/svg">
    <title>Uli, maskot burung hantu BeasiswaKu</title>

    <defs>
        <linearGradient id="uli-badan" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#60a5fa" />
            <stop offset="0.55" stop-color="#3b82f6" />
            <stop offset="1" stop-color="#4f46e5" />
        </linearGradient>
        <linearGradient id="uli-sayap" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#3b82f6" />
            <stop offset="1" stop-color="#4338ca" />
        </linearGradient>
        <linearGradient id="uli-perut" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffffff" />
            <stop offset="1" stop-color="#dbeafe" />
        </linearGradient>
        <linearGradient id="uli-paruh" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fcd34d" />
            <stop offset="1" stop-color="#fb923c" />
        </linearGradient>
        <radialGradient id="uli-pipi">
            <stop offset="0" stop-color="#f472b6" stop-opacity="0.7" />
            <stop offset="1" stop-color="#f472b6" stop-opacity="0" />
        </radialGradient>
    </defs>

    <ellipse cx="120" cy="248" rx="70" ry="9" fill="#1d4ed8" opacity="0.15" />

    {{-- Feet --}}
    <ellipse cx="96" cy="236" rx="16" ry="9" fill="url(#uli-paruh)" stroke="#1e3a8a" stroke-width="4" />
    <ellipse cx="144" cy="236" rx="16" ry="9" fill="url(#uli-paruh)" stroke="#1e3a8a" stroke-width="4" />

    {{-- Left wing (still) --}}
    <path d="M42 140c-22 18-24 52-6 72 10-10 22-34 20-64Z" fill="url(#uli-sayap)" stroke="#1e3a8a" stroke-width="4" stroke-linejoin="round" />

    {{-- Right wing (waving) --}}
    <g class="animate-wave" style="transform-box: view-box; transform-origin: 196px 150px">
        <path d="M196 150c26-10 40-42 32-66-14 4-34 26-40 56Z" fill="url(#uli-sayap)" stroke="#1e3a8a" stroke-width="4" stroke-linejoin="round" />
    </g>

    {{-- Body and belly --}}
    <ellipse cx="120" cy="150" rx="84" ry="88" fill="url(#uli-badan)" stroke="#1e3a8a" stroke-width="4" />
    <ellipse cx="120" cy="178" rx="52" ry="54" fill="url(#uli-perut)" />
    <path d="M100 170q6 6 12 0M128 170q6 6 12 0M114 190q6 6 12 0M100 208q6 6 12 0M128 208q6 6 12 0" fill="none" stroke="#93c5fd" stroke-width="4" stroke-linecap="round" />

    {{-- Soft blush --}}
    <ellipse cx="64" cy="152" rx="18" ry="11" fill="url(#uli-pipi)" />
    <ellipse cx="176" cy="152" rx="18" ry="11" fill="url(#uli-pipi)" />

    {{-- Eyes (blinking) --}}
    <g class="animate-blink" style="transform-box: fill-box; transform-origin: center">
        <circle cx="88" cy="118" r="27" fill="#fff" stroke="#1e3a8a" stroke-width="4" />
        <circle cx="152" cy="118" r="27" fill="#fff" stroke="#1e3a8a" stroke-width="4" />
        <circle cx="93" cy="121" r="12" fill="#172554" />
        <circle cx="147" cy="121" r="12" fill="#172554" />
        <circle cx="97" cy="116" r="4" fill="#fff" />
        <circle cx="151" cy="116" r="4" fill="#fff" />
    </g>

    {{-- Beak --}}
    <path d="M110 144h20l-10 14Z" fill="url(#uli-paruh)" stroke="#1e3a8a" stroke-width="3.5" stroke-linejoin="round" />

    {{-- Graduation cap with swinging tassel --}}
    <path d="M78 62c0 14 84 14 84 0v-14H78Z" fill="#1e40af" stroke="#1e3a8a" stroke-width="4" stroke-linejoin="round" />
    <path d="M120 18 200 46 120 74 40 46Z" fill="#1e3a8a" stroke="#172554" stroke-width="4" stroke-linejoin="round" />
    <circle cx="120" cy="46" r="6" fill="#fcd34d" />
    <g class="animate-wiggle" style="transform-box: view-box; transform-origin: 120px 46px">
        <path d="M120 46 178 58v34" fill="none" stroke="#fcd34d" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" />
        <path d="M171 92h14l-3 18h-8Z" fill="#fcd34d" stroke="#1e3a8a" stroke-width="2.5" stroke-linejoin="round" />
    </g>
</svg>
