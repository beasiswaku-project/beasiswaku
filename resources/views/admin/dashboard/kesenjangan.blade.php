@php($persen = fn (?float $nilai): string => $nilai === null ? '–' : number_format($nilai, 1, ',', '.').'%')

<x-layouts.app title="Dashboard kesenjangan" :breadcrumbs="['Admin', 'Laporan', 'Dashboard kesenjangan']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Dashboard kesenjangan</h1>
    <p class="mt-2 max-w-3xl text-slate-500">Mengevaluasi ketepatan sasaran beasiswa dari data saat seleksi. Populasi adalah penerima aktif atau lulus (tidak termasuk yang dicabut), ditampilkan tanpa identitas individu.</p>

    <form method="GET" action="{{ route('admin.dashboard.kesenjangan') }}" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
        <label for="filter-program" class="sr-only">Filter program</label>
        <select id="filter-program" name="program" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto sm:max-w-xs">
            <option value="">Semua program</option>
            @foreach ($daftarProgram as $program)
                <option value="{{ $program->id }}" @selected($programId === $program->id)>{{ $program->judul }}</option>
            @endforeach
        </select>

        <label for="filter-periode" class="sr-only">Filter periode</label>
        <select id="filter-periode" name="periode" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
            <option value="">Semua periode</option>
            @foreach ($daftarTahun as $item)
                <option value="{{ $item }}" @selected($tahun === $item)>Tahun {{ $item }}</option>
            @endforeach
        </select>

        <x-button variant="secondary">Terapkan</x-button>
    </form>

    @if ($populasi === 0)
        <section class="mt-6 rounded-3xl border border-blue-100 bg-white shadow-glow px-5 py-12 text-center text-sm text-slate-500">
            Data belum tersedia. Indikator muncul setelah ada penerima yang ditetapkan pada program dan periode ini.
        </section>
    @else
        <dl class="mt-6 grid gap-4 sm:grid-cols-3">
            <x-dashboard.stat label="Populasi penerima" :value="$populasi" />
            <x-dashboard.stat label="Penerima dari keluarga kurang mampu" :value="$persen($persenKurangMampu)" keterangan="KIP-K atau DTSEN desil terhitung dengan bukti valid, atau penghasilan per kapita ≤ ambang" />
            <x-dashboard.stat label="Penerima dari kabupaten 3T" :value="$persen($persen3t)" />
        </dl>

        <div class="mt-6 grid gap-6 lg:grid-cols-2">
            <section class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5" aria-labelledby="provinsi-title">
                <h2 id="provinsi-title" class="font-semibold">Sebaran penerima per provinsi</h2>

                <div class="mt-4 space-y-4">
                    @foreach ($sebaranProvinsi as $baris)
                        <x-dashboard.bar :label="$baris['provinsi']" :persen="$baris['persen']" :nilai="$baris['jumlah'].' ('.$persen($baris['persen']).')'" />
                    @endforeach
                </div>
            </section>

            <section class="overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow" aria-labelledby="pembanding-title">
                <div class="border-b border-blue-100 p-5">
                    <h2 id="pembanding-title" class="font-semibold">Pendaftar dibandingkan penerima</h2>
                    <p class="mt-1 text-sm text-slate-500">Pendaftar dihitung dari pendaftaran yang seluruh dokumen wajibnya valid. Selisih positif berarti seleksi mempersempit kesenjangan.</p>
                </div>

                <table class="w-full text-left text-sm">
                    <thead class="bg-blue-50/70 text-ink">
                        <tr>
                            <th scope="col" class="px-5 py-3.5 font-semibold">Indikator</th>
                            <th scope="col" class="px-5 py-3.5 text-right font-semibold">Pendaftar ({{ $pembanding['pendaftar']['jumlah'] }})</th>
                            <th scope="col" class="px-5 py-3.5 text-right font-semibold">Penerima ({{ $pembanding['penerima']['jumlah'] }})</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-blue-50">
                        <tr>
                            <th scope="row" class="px-5 py-3.5 font-normal">Kurang mampu</th>
                            <td class="px-5 py-3.5 text-right tabular-nums">{{ $persen($pembanding['pendaftar']['persenKurangMampu']) }}</td>
                            <td class="px-5 py-3.5 text-right tabular-nums">{{ $persen($pembanding['penerima']['persenKurangMampu']) }}</td>
                        </tr>
                        <tr>
                            <th scope="row" class="px-5 py-3.5 font-normal">Kabupaten 3T</th>
                            <td class="px-5 py-3.5 text-right tabular-nums">{{ $persen($pembanding['pendaftar']['persen3t']) }}</td>
                            <td class="px-5 py-3.5 text-right tabular-nums">{{ $persen($pembanding['penerima']['persen3t']) }}</td>
                        </tr>
                    </tbody>
                </table>
            </section>
        </div>
    @endif
</x-layouts.app>
