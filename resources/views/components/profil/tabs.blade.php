@php
    /**
     * Sections of the student's own profile.
     *
     * @var array<int, array{label: string, route: string, active: string}> $tabs
     */
    $tabs = [
        ['label' => 'Data diri', 'route' => 'mahasiswa.profil.show', 'active' => 'mahasiswa.profil.*'],
        ['label' => 'Riwayat IPK', 'route' => 'mahasiswa.riwayat-pendidikan.index', 'active' => 'mahasiswa.riwayat-pendidikan.*'],
        ['label' => 'Prestasi dan organisasi', 'route' => 'mahasiswa.prestasi.index', 'active' => 'mahasiswa.prestasi.*'],
    ];
@endphp

<nav aria-label="Profil" {{ $attributes->class('inline-flex max-w-full gap-1 overflow-x-auto rounded-2xl bg-blue-50 p-1.5 shadow-[inset_0_2px_4px_rgb(107_52_35/0.1)]') }}>
    @foreach ($tabs as $tab)
        @php($active = request()->routeIs($tab['active']))
        <a
            href="{{ route($tab['route']) }}"
            @class([
                'rounded-xl px-5 py-2 text-sm font-semibold whitespace-nowrap transition',
                '-translate-y-0.5 bg-white text-blue-700 shadow-[0_3px_0_var(--color-clay-200),0_8px_14px_-6px_rgb(107_52_35/0.3)]' => $active,
                'text-slate-600 hover:-translate-y-0.5 hover:bg-white/70 hover:text-blue-600' => ! $active,
            ])
            @if ($active) aria-current="page" @endif
        >{{ $tab['label'] }}</a>
    @endforeach
</nav>
