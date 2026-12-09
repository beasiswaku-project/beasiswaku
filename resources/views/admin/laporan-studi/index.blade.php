@use('App\Enums\StatusReview')
@use('Illuminate\Support\Str')

@php($isReviewError = old('_form') === 'laporan-review' && $errors->any())

<x-layouts.app title="Laporan studi" :breadcrumbs="['Admin', 'Penerima', 'Laporan studi']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Penerima</h1>
    <p class="mt-2 text-slate-500">Tinjau laporan perkembangan studi yang dikirim penerima.</p>

    <x-penerima.tabs class="mt-8" />

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow">
        <div class="border-b border-blue-100 p-5">
            <form method="GET" action="{{ route('admin.laporan-studi.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <label for="filter-status" class="sr-only">Filter status</label>
                <select id="filter-status" name="status" class="block w-full rounded-xl border border-blue-100 bg-white px-3.5 py-2.5 text-sm focus:border-blue-500 focus:ring-4 focus:ring-blue-100 focus:outline-none sm:w-auto">
                    <option value="">Semua status</option>
                    @foreach ($daftarStatus as $item)
                        <option value="{{ $item->value }}" @selected($status === $item)>{{ $item->label() }}</option>
                    @endforeach
                </select>
                <x-button variant="secondary">Terapkan</x-button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-blue-50/70 text-ink">
                    <tr>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Penerima</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Semester</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">IPK</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Kendala</th>
                        <th scope="col" class="px-5 py-3.5 font-semibold">Status</th>
                        <th scope="col" class="px-5 py-3.5"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-blue-50">
                    @forelse ($laporan as $item)
                        <tr class="align-top hover:bg-blue-50">
                            <td class="px-5 py-4">
                                <a href="{{ route('admin.penerima.show', $item->penerima) }}" class="font-medium hover:text-blue-600">{{ $item->penerima->pendaftaran->mahasiswa->user->nama }}</a>
                                <p class="text-slate-500">{{ $item->penerima->pendaftaran->program->judul }}</p>
                            </td>
                            <td class="px-5 py-4 tabular-nums">{{ $item->semester }}</td>
                            <td class="px-5 py-4 tabular-nums">{{ number_format((float) $item->ipk_semester, 2, ',', '.') }}</td>
                            <td class="max-w-xs px-5 py-4 text-slate-600">{{ Str::limit($item->kendala ?? '–', 120) }}</td>
                            <td class="px-5 py-4"><x-laporan-studi.status-badge :laporan="$item" /></td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                @if ($item->bukti_path)
                                    <a href="{{ route('laporan-studi.bukti', $item) }}" class="mr-2 font-medium text-blue-600 hover:text-blue-700">Bukti</a>
                                @endif
                                <button
                                    type="button"
                                    class="inline-flex items-center rounded-full border border-blue-100 bg-white px-3 py-1.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50"
                                    data-dialog-target="review-dialog"
                                    data-action="{{ route('admin.laporan-studi.review', $item) }}"
                                    data-method="PATCH"
                                    data-fields="{{ json_encode(['laporan_id' => $item->id, 'status_review' => $item->status_review === StatusReview::Revisi ? 'revisi' : 'disetujui', 'catatan' => $item->catatan]) }}"
                                >Tinjau</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-slate-500">Belum ada laporan studi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($laporan->hasPages())
            <div class="border-t border-blue-100 px-5 py-4">
                {{ $laporan->links() }}
            </div>
        @endif
    </section>

    <x-modal id="review-dialog" title="Tinjau laporan" :data-open-on-load="$isReviewError">
        <form method="POST" action="{{ $isReviewError ? route('admin.laporan-studi.review', old('laporan_id')) : '#' }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            <input type="hidden" name="_method" value="PATCH">
            <input type="hidden" name="_form" value="laporan-review">
            <input type="hidden" name="laporan_id" value="{{ old('laporan_id') }}">

            <x-form.select name="status_review" label="Hasil tinjauan">
                <option value="disetujui" @selected(old('status_review') === 'disetujui')>Disetujui</option>
                <option value="revisi" @selected(old('status_review') === 'revisi')>Perlu revisi</option>
            </x-form.select>

            <x-form.textarea name="catatan" label="Catatan" maxlength="1000" />

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Simpan</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
