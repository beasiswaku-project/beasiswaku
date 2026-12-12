<x-layouts.app title="Pencairan dana" :breadcrumbs="['Mahasiswa', 'Beasiswa saya', 'Pencairan dana']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Beasiswa saya</h1>
    <p class="mt-2 text-slate-500">Riwayat penyaluran dana beasiswa yang kamu terima.</p>

    <x-penerimaan.tabs class="mt-8" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/70 text-ink">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Program</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Periode</th>
                        <th scope="col" class="px-5 py-3.5 text-right font-semibold">Jumlah</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Tanggal cair</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50">
                    @forelse ($pencairan as $item)
                        <tr>
                            <td class="px-5 py-4">{{ $item->penerima->pendaftaran->program->judul }}</td>
                            <td class="px-5 py-4">{{ $item->periode }}</td>
                            <td class="px-5 py-4 text-right"><x-rupiah :value="$item->jumlah" /></td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-500">{{ $item->tgl_cair?->translatedFormat('j M Y') ?? '–' }}</td>
                            <td class="px-5 py-4"><x-pencairan.status-badge :pencairan="$item" /></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada pencairan. Riwayat muncul setelah kamu ditetapkan sebagai penerima.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
