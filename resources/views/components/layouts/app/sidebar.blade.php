@use('App\Enums\UserRole')

@php
    $user = auth()->user();

    /**
     * Menu items without a route are features that are not built yet.
     * `active` is the route name pattern that highlights the item.
     *
     * @var array<int, array{label: string, icon: string, route: string|null, active?: string|array<int, string>}> $menu
     */
    $menu = match ($user->role) {
        UserRole::Admin => [
            ['label' => 'Dashboard', 'icon' => 'layout-grid', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Beasiswa', 'icon' => 'graduation-cap', 'route' => 'admin.program.index', 'active' => ['admin.program.*', 'admin.penyedia.*']],
            ['label' => 'Seleksi', 'icon' => 'clipboard-check', 'route' => 'admin.pendaftaran.index', 'active' => ['admin.pendaftaran.*', 'admin.jadwal-wawancara.*', 'admin.konfigurasi-penilaian.*']],
            ['label' => 'Penerima', 'icon' => 'award', 'route' => 'admin.penerima.index', 'active' => ['admin.penerima.*', 'admin.laporan-studi.*']],
            ['label' => 'Konten', 'icon' => 'megaphone', 'route' => 'admin.pengumuman.index', 'active' => ['admin.pengumuman.*', 'admin.artikel.*', 'admin.testimoni.*']],
            ['label' => 'Pengguna', 'icon' => 'users', 'route' => 'admin.profil.index', 'active' => 'admin.profil.*'],
            ['label' => 'Laporan', 'icon' => 'file-text', 'route' => 'admin.dashboard.kesenjangan', 'active' => 'admin.dashboard.*'],
            ['label' => 'Log aktivitas', 'icon' => 'history', 'route' => 'admin.log-aktivitas.index', 'active' => 'admin.log-aktivitas.*'],
            ['label' => 'Pengaturan', 'icon' => 'settings', 'route' => 'admin.kategori.index', 'active' => ['admin.kategori.*', 'admin.jenjang.*', 'admin.wilayah.*']],
        ],
        UserRole::Mahasiswa => [
            ['label' => 'Dashboard', 'icon' => 'layout-grid', 'route' => 'mahasiswa.dashboard'],
            ['label' => 'Profil', 'icon' => 'user', 'route' => 'mahasiswa.profil.show', 'active' => ['mahasiswa.profil.*', 'mahasiswa.riwayat-pendidikan.*', 'mahasiswa.prestasi.*']],
            ['label' => 'Beasiswa', 'icon' => 'graduation-cap', 'route' => 'beasiswa.index', 'active' => ['beasiswa.*', 'mahasiswa.pencocokan']],
            ['label' => 'Pendaftaran', 'icon' => 'clipboard-check', 'route' => 'mahasiswa.pendaftaran.index', 'active' => ['mahasiswa.pendaftaran.*', 'mahasiswa.jadwal-wawancara.*']],
            ['label' => 'Beasiswa saya', 'icon' => 'award', 'route' => 'mahasiswa.laporan-studi.index', 'active' => ['mahasiswa.laporan-studi.*', 'mahasiswa.pencairan.*', 'mahasiswa.testimoni.*']],
        ],
    };
@endphp

<aside class="sticky top-0 hidden h-screen w-64 shrink-0 flex-col border-r border-blue-100 bg-white lg:flex">
    <a href="{{ route($user->role->homeRoute()) }}" class="flex h-16 shrink-0 items-center border-b border-blue-100 px-5" aria-label="{{ config('app.name') }} dashboard">
        <x-landing.logo />
    </a>

    <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Menu utama">
        <p class="px-3 text-xs font-semibold text-slate-500">{{ $user->isAdmin() ? 'Admin menu' : 'Menu' }}</p>

        <ul class="mt-2 space-y-1">
            @foreach ($menu as $item)
                <li>
                    @if ($item['route'])
                        @php($isActive = request()->routeIs($item['active'] ?? $item['route']))
                        <a
                            href="{{ route($item['route']) }}"
                            @class([
                                'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                'bg-blue-100 text-blue-700' => $isActive,
                                'text-slate-600 hover:bg-blue-50/60 hover:text-blue-700' => ! $isActive,
                            ])
                            @if ($isActive) aria-current="page" @endif
                        >
                            <x-icon :name="$item['icon']" />
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="flex cursor-not-allowed items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-400" aria-disabled="true" title="Segera hadir">
                            <x-icon :name="$item['icon']" />
                            {{ $item['label'] }}
                        </span>
                    @endif
                </li>
            @endforeach
        </ul>
    </nav>

    <div class="flex items-center gap-3 border-t border-blue-100 px-4 py-3">
        <span class="flex size-10 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">{{ $user->initials }}</span>
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold text-ink">{{ $user->nama }}</p>
            <p class="text-xs text-slate-500">{{ $user->role->label() }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="rounded-full p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600" aria-label="Keluar" title="Keluar">
                <x-icon name="log-out" class="size-4" />
            </button>
        </form>
    </div>
</aside>
