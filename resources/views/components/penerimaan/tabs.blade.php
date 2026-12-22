@php
    /**
     * Sections of the student's scholarship menu.
     *
     * @var array<int, array{label: string, route: string, active: string}> $tabs
     */
    $tabs = [
        ['label' => 'Laporan studi', 'route' => 'mahasiswa.laporan-studi.index', 'active' => 'mahasiswa.laporan-studi.*'],
        ['label' => 'Pencairan dana', 'route' => 'mahasiswa.pencairan.index', 'active' => 'mahasiswa.pencairan.*'],
        ['label' => 'Testimoni', 'route' => 'mahasiswa.testimoni.index', 'active' => 'mahasiswa.testimoni.*'],
    ];
@endphp

<nav aria-label="Beasiswa saya" {{ $attributes->class('inline-flex max-w-full gap-1 overflow-x-auto rounded-xl border border-blue-100 bg-blue-50 p-1') }}>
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
