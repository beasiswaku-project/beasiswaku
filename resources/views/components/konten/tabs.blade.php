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

<nav aria-label="Konten" {{ $attributes->class('inline-flex max-w-full gap-1 overflow-x-auto rounded-xl border border-blue-100 bg-blue-50 p-1') }}>
    @foreach ($tabs as $tab)
        @php($active = request()->routeIs($tab['active']))
        <a
            href="{{ route($tab['route']) }}"
            @class([
                'rounded-lg px-5 py-2 text-sm font-medium whitespace-nowrap transition',
                'bg-white text-blue-700 shadow-sm' => $active,
                'text-slate-600 hover:text-blue-700' => ! $active,
            ])
            @if ($active) aria-current="page" @endif
        >{{ $tab['label'] }}</a>
    @endforeach
</nav>
