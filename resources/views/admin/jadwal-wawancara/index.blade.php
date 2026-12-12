@php($isFiltered = array_filter($filter) !== [])

<x-layouts.app title="Jadwal wawancara" :breadcrumbs="['Admin', 'Seleksi', 'Jadwal wawancara']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Seleksi</h1>
    <p class="mt-2 text-slate-500">Jadwal wawancara dibuat dari halaman detail pendaftaran yang dokumen wajibnya sudah valid.</p>

    <x-seleksi.tabs class="mt-8" />

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="border-b border-blue-100 p-5">
            <form method="GET" action="{{ route('admin.jadwal-wawancara.index') }}" class="flex w-full flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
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
                        <a href="{{ route('admin.jadwal-wawancara.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-900">Reset</a>
                    @endif
                </div>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/70 text-ink">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Waktu</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Pendaftar</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Lokasi atau tautan</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3.5"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50">
                    @forelse ($jadwal as $item)
                        <tr class="hover:bg-blue-50">
                            <td class="px-5 py-4 whitespace-nowrap">{{ $item->tanggal->translatedFormat('j M Y, H:i') }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.pendaftaran.show', $item->pendaftaran) }}" class="font-medium hover:text-blue-600">{{ $item->pendaftaran->mahasiswa->user->nama }}</a>
                                <p class="text-slate-500">{{ $item->pendaftaran->program->judul }}</p>
                            </td>
                            <td class="px-5 py-4 break-all text-slate-700">{{ $item->lokasi_atau_link }}</td>
                            <td class="px-5 py-4"><x-jadwal.status-badge :jadwal="$item" /></td>
                            <td class="px-5 py-4"><x-jadwal.aksi :jadwal="$item" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">
                                {{ $isFiltered ? 'Tidak ada jadwal yang cocok dengan filter ini.' : 'Belum ada jadwal wawancara.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($jadwal->hasPages())
            <div class="border-t border-blue-100 px-5 py-4">
                {{ $jadwal->links() }}
            </div>
        @endif
    </section>

    <x-jadwal.ubah-dialog />
</x-layouts.app>
