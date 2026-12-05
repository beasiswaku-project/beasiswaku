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

<x-layouts.base :title="$title" class="bg-blue-50/60">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('pengumuman.index') }}" class="flex items-center gap-3">
                <span class="flex size-9 items-center justify-center rounded-lg bg-blue-500 text-white">
                    <x-icon name="sparkles" />
                </span>
                <span class="text-lg font-semibold">{{ config('app.name') }}</span>
            </a>

            <nav aria-label="Menu publik" class="flex flex-wrap items-center gap-1 text-sm font-medium">
                @foreach ($menu as $item)
                    @php($isActive = request()->routeIs($item['active']))
                    <a
                        href="{{ route($item['route']) }}"
                        @class(['rounded-lg px-3 py-2 transition', 'bg-blue-50 text-blue-700' => $isActive, 'text-gray-700 hover:bg-gray-100' => ! $isActive])
                        @if ($isActive) aria-current="page" @endif
                    >{{ $item['label'] }}</a>
                @endforeach

                @auth
                    <a href="{{ route(auth()->user()->role->homeRoute()) }}" class="ml-2 rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white transition hover:bg-blue-600">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="ml-2 rounded-lg bg-blue-500 px-4 py-2 font-semibold text-white transition hover:bg-blue-600">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-10 sm:px-6">
        {{ $slot }}
    </main>
</x-layouts.base>
