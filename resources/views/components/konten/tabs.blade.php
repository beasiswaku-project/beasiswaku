@php
    /**
     * Sections of the admin content menu.
     *
     * @var array<int, array{label: string, route: string, active: string}> $tabs
     */
    $tabs = [
        ['label' => 'Pengumuman', 'route' => 'admin.pengumuman.index', 'active' => 'admin.pengumuman.*'],
        ['label' => 'Artikel', 'route' => 'admin.artikel.index', 'active' => 'admin.artikel.*'],
        ['label' => 'Testimoni', 'route' => 'admin.testimoni.index', 'active' => 'admin.testimoni.*'],
    ];
@endphp

<nav aria-label="Konten" {{ $attributes->class('inline-flex max-w-full gap-1 overflow-x-auto rounded-xl bg-gray-100 p-1') }}>
    @foreach ($tabs as $tab)
        @php($active = request()->routeIs($tab['active']))
        <a
            href="{{ route($tab['route']) }}"
            @class([
                'rounded-lg px-5 py-2 text-sm font-medium whitespace-nowrap transition',
                'bg-white text-gray-900 shadow-sm' => $active,
                'text-gray-700 hover:text-gray-900' => ! $active,
            ])
            @if ($active) aria-current="page" @endif
        >{{ $tab['label'] }}</a>
    @endforeach
</nav>
