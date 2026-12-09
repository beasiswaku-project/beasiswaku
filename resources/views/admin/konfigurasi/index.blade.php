@php
    $labelBobot = ['ekonomi' => 'Skor ekonomi', 'ipk' => 'IPK', 'prestasi' => 'Prestasi', 'esai' => 'Esai', 'wawancara' => 'Wawancara'];
    $labelEkonomi = ['penghasilan' => 'Penghasilan per kapita', 'bantuan' => 'KIP-K/DTSEN', 'wilayah' => 'Prioritas wilayah'];
    $persen = fn (float $nilai): int => (int) round($nilai * 100);
@endphp

<x-layouts.app title="Konfigurasi penilaian" :breadcrumbs="['Admin', 'Seleksi', 'Konfigurasi penilaian']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Seleksi</h1>
    <p class="mt-2 text-slate-500">Bobot dan ambang penilaian disimpan berversi. Versi lama tidak dapat diubah atau dihapus.</p>

    <x-seleksi.tabs class="mt-8" />

    <x-flash class="mt-6" />

    <section class="mt-6 rounded-3xl border border-blue-100 bg-white shadow-glow p-5" aria-labelledby="versi-baru-title">
        <h2 id="versi-baru-title" class="font-semibold">Buat versi baru</h2>
        <p class="mt-1 text-sm text-slate-500">Versi baru hanya dipakai program yang dibuat sesudahnya. Setiap kelompok bobot harus berjumlah 100%.</p>

        <form method="POST" action="{{ route('admin.konfigurasi-penilaian.store') }}" class="mt-5 space-y-6" novalidate>
            @csrf

            <fieldset>
                <legend class="text-sm font-semibold">Bobot nilai akhir (%)</legend>
                <div class="mt-3 grid gap-4 sm:grid-cols-5">
                    @foreach ($terbaru->bobotNilaiAkhir() as $komponen => $bobot)
                        <x-form.field :name="'bobot['.$komponen.']'" :id="'bobot-'.$komponen" :label="$labelBobot[$komponen]" type="number" min="0" max="100" :value="old('bobot.'.$komponen, $persen($bobot))" />
                    @endforeach
                </div>
                @if ($pesan = $errors->first('bobot') ?: $errors->first('bobot.*'))
                    <p class="mt-1.5 text-sm text-red-600" data-error>{{ $pesan }}</p>
                @endif
            </fieldset>

            <fieldset>
                <legend class="text-sm font-semibold">Bobot skor ekonomi (%)</legend>
                <div class="mt-3 grid gap-4 sm:grid-cols-3">
                    @foreach ($terbaru->bobotSkorEkonomi() as $komponen => $bobot)
                        <x-form.field :name="'bobot_ekonomi['.$komponen.']'" :id="'bobot-ekonomi-'.$komponen" :label="$labelEkonomi[$komponen]" type="number" min="0" max="100" :value="old('bobot_ekonomi.'.$komponen, $persen($bobot))" />
                    @endforeach
                </div>
                @if ($pesan = $errors->first('bobot_ekonomi') ?: $errors->first('bobot_ekonomi.*'))
                    <p class="mt-1.5 text-sm text-red-600" data-error>{{ $pesan }}</p>
                @endif
            </fieldset>

            <fieldset>
                <legend class="text-sm font-semibold">Batas penghasilan per kapita (Rp per bulan)</legend>
                <div class="mt-3 grid gap-4 sm:grid-cols-5">
                    @foreach ($terbaru->batasPenghasilan() as $index => $batas)
                        <x-form.field :name="'batas_penghasilan['.$index.']'" :id="'batas-'.$index" :label="'≤ batas → skor '.$batas['skor']" type="number" min="1" :value="old('batas_penghasilan.'.$index, $batas['maksimum'])" />
                    @endforeach
                </div>
                <p class="mt-2 text-sm text-slate-500">Penghasilan di atas batas terakhir mendapat skor 0.</p>
                @if ($pesan = $errors->first('batas_penghasilan') ?: $errors->first('batas_penghasilan.*'))
                    <p class="mt-1.5 text-sm text-red-600" data-error>{{ $pesan }}</p>
                @endif
            </fieldset>

            <div class="grid gap-4 sm:grid-cols-2">
                <x-form.field name="desil_dtsen_maksimum" label="Desil DTSEN maksimum yang dihitung" type="number" min="1" max="10" :value="$terbaru->desilDtsenMaksimum()" />
                <x-form.field name="kurang_mampu_per_kapita" label="Ambang kurang mampu (Rp per kapita)" type="number" min="1" :value="$terbaru->ambangKurangMampu()" />
            </div>

            <x-button>Simpan sebagai versi baru</x-button>
        </form>
    </section>

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow" aria-labelledby="riwayat-title">
        <h2 id="riwayat-title" class="border-b border-blue-100 p-5 font-semibold">Riwayat versi</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/70 text-ink">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Versi</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Bobot nilai akhir</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Bobot skor ekonomi</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Ambang</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Dibuat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50">
                    @forelse ($daftarVersi as $versi)
                        <tr>
                            <td class="px-5 py-4 font-semibold">
                                {{ $versi->versi }}
                                <p class="text-xs font-normal text-slate-500">{{ $versi->program_count }} program</p>
                            </td>
                            <td class="px-5 py-4 text-slate-700">
                                @foreach ($versi->bobotNilaiAkhir() as $komponen => $bobot)
                                    <span class="whitespace-nowrap">{{ $labelBobot[$komponen] }} {{ $persen($bobot) }}%</span>@unless ($loop->last) · @endunless
                                @endforeach
                            </td>
                            <td class="px-5 py-4 text-slate-700">
                                @foreach ($versi->bobotSkorEkonomi() as $komponen => $bobot)
                                    <span class="whitespace-nowrap">{{ $labelEkonomi[$komponen] }} {{ $persen($bobot) }}%</span>@unless ($loop->last) · @endunless
                                @endforeach
                            </td>
                            <td class="px-5 py-4 text-slate-700">
                                Desil ≤ {{ $versi->desilDtsenMaksimum() }} · Kurang mampu ≤ <x-rupiah :value="$versi->ambangKurangMampu()" />
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-slate-500">
                                {{ $versi->created_at?->translatedFormat('j M Y') }}
                                <p class="text-xs">{{ $versi->pembuat->nama }}</p>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-slate-500">Belum ada versi. Versi 1 dibuat otomatis saat program pertama dibuat, atau simpan formulir di atas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</x-layouts.app>
