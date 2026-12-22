@props([
    'title',
    'subtitle' => null,
    'seed' => 7,
    'withLogo' => true,
])

{{--
    Decorative side panel for the sign-in pages: a pale blue surface with a WebGL
    scene of floating study objects behind the copy. The scene is optional
    (see resources/js/three/mount.js); without it the plain surface remains.
--}}
<section {{ $attributes->class(['relative hidden flex-col justify-center overflow-hidden border-r border-blue-100 bg-blue-50 px-12 py-16 md:flex']) }}>
    <div class="scene-3d" data-scene="ambient" data-scene-seed="{{ $seed }}" data-scene-distance="14"></div>
    <div class="pointer-events-none absolute inset-0 bg-linear-to-r from-blue-50 via-blue-50/70 to-transparent" aria-hidden="true"></div>

    <div class="relative">
        @if ($withLogo)
            <a href="{{ route('home') }}" class="inline-block" aria-label="Kembali ke beranda {{ config('app.name') }}"><x-landing.logo /></a>
        @endif

        <h1 @class(['text-4xl leading-tight font-semibold tracking-tight text-ink', 'mt-14' => $withLogo])>{{ $title }}</h1>

        @if ($subtitle)
            <p class="mt-4 max-w-md text-lg text-slate-600">{{ $subtitle }}</p>
        @endif

        {{ $slot }}
    </div>
</section>
