@props(['title' => null])

@php
    /**
     * Public pages anyone can read without signing in.
     *
     * @var array<int, array{label: string, route: string, active: string}> $menu
     */
    $menu = [
        ['label' => 'Pengumuman', 'route' => 'pengumuman.index', 'active' => 'pengumuman.*'],
        ['label' => 'Artikel', 'route' => 'artikel.index', 'active' => 'artikel.*'],
        ['label' => 'Testimoni', 'route' => 'testimoni.index', 'active' => 'testimoni.*'],
    ];
@endphp

<x-layouts.base :title="$title" class="overflow-x-hidden bg-linear-to-b from-blue-50 via-white to-indigo-50/60 [&_:is(h1,h2)]:font-display">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="grid-floor opacity-50"></div>
    </div>

    <header class="sticky top-0 z-40 px-4 pt-4">
        <div class="glass mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 rounded-[2rem] py-2 pr-2 pl-3 shadow-glow sm:rounded-full">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name') }} beranda">
                <x-landing.logo />
            </a>

            <nav aria-label="Menu publik" class="flex flex-wrap items-center gap-1 text-sm font-semibold">
                @foreach ($menu as $item)
                    @php($isActive = request()->routeIs($item['active']))
                    <a
                        href="{{ route($item['route']) }}"
                        @class(['rounded-full px-4 py-2 transition', 'bg-blue-50 text-blue-700' => $isActive, 'text-slate-600 hover:bg-blue-50 hover:text-blue-600' => ! $isActive])
                        @if ($isActive) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                @endforeach

                @auth
                    <x-landing.button :href="route(auth()->user()->role->homeRoute())" class="ml-1 px-5 py-2">Dashboard</x-landing.button>
                @else
                    <x-landing.button :href="route('login')" class="ml-1 px-5 py-2">Masuk</x-landing.button>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {{ $slot }}
    </main>
</x-layouts.base>
