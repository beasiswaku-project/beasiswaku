@php($isFiltered = $search !== '' || array_filter($filter) !== [])

<x-layouts.app title="Penerima" :breadcrumbs="['Admin', 'Penerima']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Penerima</h1>
    <p class="mt-2 text-slate-500">Penerima ditetapkan dari halaman peringkat setiap program.</p>

    <x-penerima.tabs class="mt-8" />

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="border-b border-blue-100 p-5">
            <form method="GET" action="{{ route('admin.penerima.index') }}" role="search" class="flex w-full flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                <div class="relative w-full sm:max-w-xs">
                    <label for="q" class="sr-only">Cari penerima</label>
                    <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3.5 size-4 -translate-y-1/2 text-slate-400" />
                    <input
                        id="q"
                        name="q"
                        type="search"
                        value="{{ $search }}"
                        placeholder="Cari nama atau program"
                        class="block w-full rounded-xl border border-blue-100 bg-white py-2.5 pr-3.5 pl-10 text-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none"
                    >
                </div>

                <label for="filter-program" class="sr-only">Filter program</label>
                <select id="filter-program" name="program" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto sm:max-w-xs">
                    <option value="">Semua program</option>
                    @foreach ($daftarProgram as $program)
                        <option value="{{ $program->id }}" @selected(($filter['program'] ?? '') == $program->id)>{{ $program->judul }}</option>
                    @endforeach
                </select>

                <label for="filter-status" class="sr-only">Filter status</label>
                <select id="filter-status" name="status" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
                    <option value="">Semua status</option>
                    @foreach ($daftarStatus as $status)
                        <option value="{{ $status->value }}" @selected(($filter['status'] ?? '') === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>

                <div class="flex items-center gap-3">
                    <x-button variant="secondary">Terapkan</x-button>
                    @if ($isFiltered)
                        <a href="{{ route('admin.penerima.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/70 text-ink">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Penerima</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Program</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Peringkat</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Ditetapkan</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50">
                    @forelse ($penerima as $item)
                        <tr class="hover:bg-blue-50">
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.penerima.show', $item) }}" class="font-medium hover:text-blue-600">{{ $item->pendaftaran->mahasiswa->user->nama }}</a>
                                <p class="text-slate-500">{{ $item->pendaftaran->mahasiswa->user->email }}</p>
                            </td>
                            <td class="px-5 py-4">{{ $item->pendaftaran->program->judul }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ $item->pendaftaran->peringkat ?? '–' }}</td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-500">{{ $item->tgl_penetapan?->translatedFormat('j M Y') }}</td>
                            <td class="px-5 py-4"><x-penerima.status-badge :penerima="$item" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                                {{ $isFiltered ? 'Tidak ada penerima yang cocok dengan filter ini.' : 'Belum ada penerima yang ditetapkan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($penerima->hasPages())
            <div class="border-t border-blue-100 px-5 py-4">
                {{ $penerima->links() }}
            </div>
        @endif
    </section>
</x-layouts.app>
