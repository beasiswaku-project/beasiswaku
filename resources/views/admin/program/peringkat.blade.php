@php($angka = fn ($nilai): string => $nilai === null ? '–' : number_format((float) $nilai, 2, ',', '.'))

<x-layouts.app :title="'Peringkat · '.$program->judul" :breadcrumbs="['Admin', 'Beasiswa', 'Program', $program->judul, 'Peringkat']">
    <a href="{{ route('admin.program.show', $program) }}" class="inline-flex items-center gap-1 text-sm font-medium text-gray-500 hover:text-gray-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke program
    </a>

    <h1 class="mt-4 text-3xl font-semibold tracking-tight">Peringkat pendaftar</h1>
    <p class="mt-2 text-gray-500">{{ $program->judul }} · Kuota {{ $program->kuota }} · Konfigurasi versi {{ $program->konfigurasi->versi }}</p>

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-900">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">#</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Pendaftar</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold">Ekonomi</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold">IPK</th>
                        @foreach ($daftarKomponen as $komponen)
                            <th scope="col" class="px-5 py-3.5 text-right font-semibold">{{ $komponen->label() }}</th>
                        @endforeach
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold">Nilai akhir</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($pendaftaran as $item)
                        <tr @class(['hover:bg-gray-50', 'bg-blue-50/40' => $item->peringkat !== null && $item->peringkat <= $program->kuota])>
                            <td class="px-5 py-4 font-semibold tabular-nums">{{ $item->peringkat ?? '–' }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.pendaftaran.penilaian.index', $item) }}" class="font-medium hover:text-blue-600">{{ $item->mahasiswa->user->nama }}</a>
                            </td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ $angka($item->skor_ekonomi) }}</td>
                            <td class="px-5 py-4 text-right tabular-nums">{{ $angka($skorIpk(isset($item->snapshot_ekonomi['ipk_terakhir']) ? (float) $item->snapshot_ekonomi['ipk_terakhir'] : null)) }}</td>
                            @foreach ($daftarKomponen as $komponen)
                                <td class="px-5 py-4 text-right tabular-nums">{{ $angka($item->nilaiKomponen($komponen)) }}</td>
                            @endforeach
                            <td class="px-5 py-4 text-right font-semibold tabular-nums">{{ $angka($item->nilai_akhir) }}</td>
                            <td class="px-5 py-4"><x-pendaftaran.status-badge :pendaftaran="$item" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 5 + count($daftarKomponen) }}" class="px-5 py-12 text-center text-gray-500">Belum ada pendaftaran yang dikirim.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="border-t border-gray-200 px-5 py-3 text-xs text-gray-500">Baris berwarna berada dalam kuota. Nilai sama diurutkan berdasarkan skor ekonomi, lalu waktu pengiriman paling awal.</p>
    </section>
</x-layouts.app>
