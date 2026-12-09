@php
    $angka = fn ($nilai): string => $nilai === null ? '–' : number_format((float) $nilai, 2, ',', '.');
    $isKuotaPenuh = $jumlahPenerima >= $program->kuota;
@endphp

<x-layouts.app :title="'Peringkat · '.$program->judul" :breadcrumbs="['Admin', 'Beasiswa', 'Program', $program->judul, 'Peringkat']">
    <a href="{{ route('admin.program.show', $program) }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke program
    </a>

    <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-ink">Peringkat pendaftar</h1>
    <p class="mt-2 text-slate-500">{{ $program->judul }} · {{ $jumlahPenerima }} dari kuota {{ $program->kuota }} penerima · Konfigurasi versi {{ $program->konfigurasi->versi }}</p>

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/70 text-ink">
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
                        <th scope="col" class="px-5 py-3.5"><span class="sr-only">Penetapan</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50">
                    @forelse ($pendaftaran as $item)
                        <tr @class(['hover:bg-blue-50', 'bg-blue-50/40' => $item->peringkat !== null && $item->peringkat <= $program->kuota])>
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
                            <td class="px-5 py-4 text-right">
                                @if ($item->penerima)
                                    <a href="{{ route('admin.penerima.show', $item->penerima) }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">Lihat penerima</a>
                                @elseif ($item->peringkat !== null)
                                    <button
                                        type="button"
                                        class="inline-flex items-center gap-1.5 rounded-full border border-blue-100 bg-white px-3 py-1.5 text-sm font-semibold text-blue-700 whitespace-nowrap transition hover:bg-blue-50"
                                        data-dialog-target="penerima-dialog"
                                        data-dialog-title="Tetapkan {{ $item->mahasiswa->user->nama }}"
                                        data-fields="{{ json_encode(['pendaftaran_id' => $item->id, 'alasan_penetapan' => '', 'konfirmasi_kuota' => false]) }}"
                                    >
                                        <x-icon name="check" class="size-4" />
                                        Tetapkan
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 6 + count($daftarKomponen) }}" class="px-5 py-12 text-center text-slate-500">Belum ada pendaftaran yang dikirim.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <p class="border-t border-blue-100 px-5 py-3 text-xs text-slate-500">Baris berwarna berada dalam kuota. Nilai sama diurutkan berdasarkan skor ekonomi, lalu waktu pengiriman paling awal.</p>
    </section>

    <x-modal id="penerima-dialog" title="Tetapkan penerima" :data-open-on-load="$errors->hasAny(['pendaftaran_id', 'alasan_penetapan', 'konfirmasi_kuota'])">
        <form method="POST" action="{{ route('admin.penerima.store') }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            <input type="hidden" name="pendaftaran_id" value="{{ old('pendaftaran_id') }}">

            @error('pendaftaran_id')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div>
                <x-form.textarea name="alasan_penetapan" label="Alasan penetapan" maxlength="1000" />
                <p class="mt-1.5 text-sm text-slate-500">Wajib diisi jika pendaftar dengan peringkat lebih tinggi belum ditetapkan.</p>
            </div>

            @if ($isKuotaPenuh)
                <div class="rounded-lg border border-amber-200 bg-amber-50 p-4">
                    <x-form.checkbox name="konfirmasi_kuota" label="Tetap tetapkan meskipun kuota sudah terpenuhi" description="Kuota program ini {{ $program->kuota }} penerima dan sudah terisi." />
                </div>
            @endif

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Tetapkan penerima</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
