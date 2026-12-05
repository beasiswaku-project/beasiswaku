<x-layouts.app title="Pencairan dana" :breadcrumbs="['Mahasiswa', 'Beasiswa saya', 'Pencairan dana']">
    <h1 class="text-3xl font-semibold tracking-tight">Beasiswa saya</h1>
    <p class="mt-2 text-gray-500">Riwayat penyaluran dana beasiswa yang kamu terima.</p>

    <x-penerimaan.tabs class="mt-8" />

    <section class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-gray-900">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Program</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Periode</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold">Jumlah</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Tanggal cair</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($pencairan as $item)
                        <tr>
                            <td class="px-5 py-4">{{ $item->penerima->pendaftaran->program->judul }}</td>
                            <td class="px-5 py-4">{{ $item->periode }}</td>
                            <td class="px-5 py-4 text-right"><x-rupiah :value="$item->jumlah" /></td>
                            <td class="px-5 py-4 whitespace-nowrap text-gray-500">{{ $item->tgl_cair?->translatedFormat('j M Y') ?? '–' }}</td>
                            <td class="px-5 py-4"><x-pencairan.status-badge :pencairan="$item" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-gray-500">Belum ada pencairan. Riwayat muncul setelah kamu ditetapkan sebagai penerima.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
