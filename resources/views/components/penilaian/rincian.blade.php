@props(['pendaftaran', 'rincian'])

@php($angka = fn (?float $nilai): string => $nilai === null ? '–' : number_format($nilai, 2, ',', '.'))

{{-- Every component of the final score with its weight, so the result can be traced (KF-22). --}}
<section {{ $attributes->class('overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow') }} aria-labelledby="rincian-title">
    <div class="flex flex-col gap-2 border-b border-blue-100 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 id="rincian-title" class="font-semibold">Rincian nilai</h2>
            <p class="mt-1 text-sm text-slate-500">
                Konfigurasi penilaian versi {{ $pendaftaran->program->konfigurasi->versi }}.
                @if ($pendaftaran->program->isSkorEkonomiTerkunci())
                    Skor ekonomi sudah dikunci.
                @else
                    Skor ekonomi masih sementara sampai tahap administrasi selesai.
                @endif
            </p>
        </div>
        <dl class="flex gap-6 text-sm">
            <div>
                <dt class="text-slate-500">Nilai akhir</dt>
                <dd class="text-2xl font-semibold tabular-nums">{{ $angka($pendaftaran->nilai_akhir === null ? null : (float) $pendaftaran->nilai_akhir) }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Peringkat</dt>
                <dd class="text-2xl font-semibold tabular-nums">{{ $pendaftaran->peringkat ?? '–' }}</dd>
            </div>
        </dl>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-blue-50/70 text-ink">
                <tr>
                    <th scope="col" class="px-5 py-3.5 font-semibold">Komponen</th>
                    <th scope="col" class="px-5 py-3.5 text-right font-semibold">Skor (0–100)</th>
                    <th scope="col" class="px-5 py-3.5 text-right font-semibold">Bobot</th>
                    <th scope="col" class="px-5 py-3.5 text-right font-semibold">Kontribusi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-blue-50">
                @foreach ($rincian as $baris)
                    <tr>
                        <td class="px-5 py-3.5">{{ $baris['label'] }}</td>
                        <td class="px-5 py-3.5 text-right tabular-nums">{{ $angka($baris['skor']) }}</td>
                        <td class="px-5 py-3.5 text-right tabular-nums">{{ round($baris['bobot'] * 100) }}%</td>
                        <td class="px-5 py-3.5 text-right tabular-nums">{{ $angka($baris['kontribusi']) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <p class="border-t border-blue-100 px-5 py-3 text-xs text-slate-500">Komponen yang belum dinilai dihitung 0 pada nilai akhir.</p>
</section>
