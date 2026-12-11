@php($isFiltered = array_filter($filter) !== [])

<x-layouts.app title="Log aktivitas" :breadcrumbs="['Admin', 'Log aktivitas']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Log aktivitas</h1>
    <p class="mt-2 text-slate-500">Jejak aksi penting Admin. Catatan dibuat otomatis oleh sistem dan tidak dapat diubah atau dihapus.</p>

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="border-b border-blue-100 p-5">
            <form method="GET" action="{{ route('admin.log-aktivitas.index') }}" role="search" class="flex w-full flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-end">
                <div>
                    <label for="filter-pelaku" class="mb-1 block text-xs font-medium text-slate-500">Pelaku</label>
                    <select id="filter-pelaku" name="pelaku" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto sm:max-w-xs">
                        <option value="">Semua admin</option>
                        @foreach ($daftarPelaku as $admin)
                            <option value="{{ $admin->id }}" @selected(($filter['pelaku'] ?? '') == $admin->id)>{{ $admin->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-aksi" class="mb-1 block text-xs font-medium text-slate-500">Aksi</label>
                    <select id="filter-aksi" name="aksi" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
                        <option value="">Semua aksi</option>
                        @foreach ($daftarAksi as $kode => $label)
                            <option value="{{ $kode }}" @selected(($filter['aksi'] ?? '') === $kode)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="filter-dari" class="mb-1 block text-xs font-medium text-slate-500">Dari tanggal</label>
                    <input id="filter-dari" name="dari" type="date" value="{{ $filter['dari'] ?? '' }}" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
                </div>

                <div>
                    <label for="filter-sampai" class="mb-1 block text-xs font-medium text-slate-500">Sampai tanggal</label>
                    <input id="filter-sampai" name="sampai" type="date" value="{{ $filter['sampai'] ?? '' }}" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
                </div>

                <div class="flex items-center gap-3">
                    <x-button variant="secondary">Terapkan</x-button>
                    @if ($isFiltered)
                        <a href="{{ route('admin.log-aktivitas.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/70 text-ink">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Waktu</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Pelaku</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Aksi</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Data</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Sebelum</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Sesudah</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Alasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50 align-top">
                    @forelse ($log as $item)
                        <tr class="hover:bg-blue-50">
                            <td class="px-5 py-4 whitespace-nowrap tabular-nums text-slate-500">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-5 py-4 whitespace-nowrap font-medium">{{ $item->pelaku->nama }}</td>
                            <td class="px-5 py-4 whitespace-nowrap">{{ $item->labelAksi() }}</td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-500">{{ str_replace('_', ' ', $item->entitas) }} #{{ $item->entitas_id }}</td>
                            <td class="px-5 py-4"><x-log-aktivitas.data :data="$item->data_lama" /></td>
                            <td class="px-5 py-4"><x-log-aktivitas.data :data="$item->data_baru" /></td>
                            <td class="px-5 py-4 text-slate-500">{{ $item->alasan ?? '–' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center text-slate-500">
                                @if ($isFiltered)
                                    Tidak ada aktivitas yang cocok dengan filter ini.
                                @else
                                    Belum ada aktivitas yang tercatat.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($log->hasPages())
            <div class="border-t border-blue-100 px-5 py-4">
                {{ $log->links() }}
            </div>
        @endif
    </section>
</x-layouts.app>
