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

<x-layouts.base :title="$title" class="overflow-x-clip [&_:is(h1,h2)]:font-display">
    <header class="sticky top-0 z-40 border-b border-blue-100 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-x-4 gap-y-2 px-4 py-2.5 sm:px-6">
            <a href="{{ route('home') }}" aria-label="{{ config('app.name') }} beranda">
                <x-landing.logo />
            </a>

            <nav aria-label="Menu publik" class="order-last flex w-full items-center gap-1 text-sm font-medium sm:order-none sm:ml-auto sm:w-auto">
                @foreach ($menu as $item)
                    @php($isActive = request()->routeIs($item['active']))
                    <a
                        href="{{ route($item['route']) }}"
                        @class(['rounded-xl px-3 py-2 transition sm:px-4', 'bg-blue-50 text-blue-700' => $isActive, 'text-slate-600 hover:bg-blue-50 hover:text-blue-600' => ! $isActive])
                        @if ($isActive) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                @endforeach
            </nav>

            @auth
                <x-landing.button :href="route(auth()->user()->role->homeRoute())" class="px-5 py-2">Dashboard</x-landing.button>
            @else
                <x-landing.button :href="route('login')" class="px-5 py-2">Masuk</x-landing.button>
            @endauth
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {{ $slot }}
    </main>
</x-layouts.base>
