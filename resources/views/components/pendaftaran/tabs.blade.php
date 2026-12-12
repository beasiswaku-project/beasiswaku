@php
    /**
     * Sections of the student's registration menu.
     *
     * @var array<int, array{label: string, route: string, active: string}> $tabs
     */
    $tabs = [
        ['label' => 'Pendaftaran', 'route' => 'mahasiswa.pendaftaran.index', 'active' => 'mahasiswa.pendaftaran.*'],
        ['label' => 'Jadwal wawancara', 'route' => 'mahasiswa.jadwal-wawancara.index', 'active' => 'mahasiswa.jadwal-wawancara.*'],
    ];
@endphp

<nav aria-label="Pendaftaran" {{ $attributes->class('inline-flex max-w-full gap-1 overflow-x-auto rounded-xl bg-slate-100 p-1') }}>
    @foreach ($tabs as $tab)
        @php($active = request()->routeIs($tab['active']))
        <a
            href="{{ route($tab['route']) }}"
            @class([
                'rounded-lg px-5 py-2 text-sm font-medium whitespace-nowrap transition',
                'bg-white text-slate-900 shadow-sm' => $active,
                'text-slate-700 hover:text-slate-900' => ! $active,
            ])
            @if ($active) aria-current="page" @endif
        >{{ $tab['label'] }}</a>
    @endforeach
</nav>
