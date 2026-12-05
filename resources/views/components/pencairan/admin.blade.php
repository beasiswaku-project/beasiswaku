@props(['penerima', 'daftarStatus'])

@php
    $editingId = old('_form') === 'pencairan-edit' ? old('pencairan_id') : null;
    $isPencairanError = in_array(old('_form'), ['pencairan-create', 'pencairan-edit'], true) && $errors->any();
@endphp

{{-- Disbursement records on the recipient detail page (PBI-17). --}}
<section {{ $attributes->class('overflow-hidden rounded-xl border border-gray-200 bg-white') }} aria-labelledby="pencairan-title">
    <div class="flex flex-col gap-4 border-b border-gray-200 p-5 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 id="pencairan-title" class="font-semibold">Pencairan dana</h2>
            <p class="mt-1 text-sm text-gray-500">Catatan penyaluran dana per periode. Tidak ada transaksi pembayaran yang diproses sistem.</p>
        </div>

        @if ($penerima->isAktif())
            <button
                type="button"
                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-600 focus:ring-4 focus:ring-blue-100 focus:outline-none"
                data-dialog-target="pencairan-dialog"
                data-dialog-title="Catat pencairan"
                data-action="{{ route('admin.penerima.pencairan.store', $penerima) }}"
                data-fields="{{ json_encode(['_form' => 'pencairan-create', 'pencairan_id' => '', 'periode' => '', 'jumlah' => '', 'status' => 'menunggu', 'tgl_cair' => '']) }}"
            >
                <x-icon name="plus" class="size-4" />
                Catat pencairan
            </button>
        @endif
    </div>

    <ul class="divide-y divide-gray-100">
        @forelse ($penerima->pencairan as $pencairan)
            <li class="flex items-center justify-between gap-4 px-5 py-4 text-sm">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-medium">{{ $pencairan->periode }}</span>
                        <x-pencairan.status-badge :pencairan="$pencairan" />
                    </div>
                    <p class="text-gray-500">
                        <x-rupiah :value="$pencairan->jumlah" />
                        @if ($pencairan->tgl_cair)
                            · cair {{ $pencairan->tgl_cair->translatedFormat('j M Y') }}
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-1">
                    <button
                        type="button"
                        class="rounded-lg p-2 text-gray-700 hover:bg-gray-100"
                        aria-label="Ubah pencairan {{ $pencairan->periode }}"
                        title="Ubah"
                        data-dialog-target="pencairan-dialog"
                        data-dialog-title="Ubah pencairan"
                        data-action="{{ route('admin.pencairan.update', $pencairan) }}"
                        data-method="PUT"
                        data-fields="{{ json_encode(['_form' => 'pencairan-edit', 'pencairan_id' => $pencairan->id, 'periode' => $pencairan->periode, 'jumlah' => (int) $pencairan->jumlah, 'status' => $pencairan->status->value, 'tgl_cair' => $pencairan->tgl_cair?->toDateString()]) }}"
                    >
                        <x-icon name="pencil" class="size-4" />
                    </button>

                    <form method="POST" action="{{ route('admin.pencairan.destroy', $pencairan) }}" data-confirm="Hapus catatan pencairan {{ $pencairan->periode }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg p-2 text-red-500 hover:bg-red-50" aria-label="Hapus pencairan {{ $pencairan->periode }}" title="Hapus">
                            <x-icon name="trash" class="size-4" />
                        </button>
                    </form>
                </div>
            </li>
        @empty
            <li class="px-5 py-8 text-center text-sm text-gray-500">Belum ada catatan pencairan.</li>
        @endforelse
    </ul>
</section>

<x-modal id="pencairan-dialog" :title="$editingId ? 'Ubah pencairan' : 'Catat pencairan'" :data-open-on-load="$isPencairanError">
    <form
        method="POST"
        action="{{ $editingId ? route('admin.pencairan.update', $editingId) : route('admin.penerima.pencairan.store', $penerima) }}"
        class="space-y-5 px-6 py-5"
        novalidate
    >
        @csrf
        <input type="hidden" name="_method" value="PUT" @disabled(! $editingId)>
        <input type="hidden" name="_form" value="{{ $editingId ? 'pencairan-edit' : 'pencairan-create' }}">
        <input type="hidden" name="pencairan_id" value="{{ $editingId }}">

        <x-form.field name="periode" label="Periode" maxlength="50" placeholder="Contoh: Semester Ganjil 2026/2027" required />
        <x-form.field name="jumlah" label="Jumlah (Rp)" inputmode="numeric" placeholder="Contoh: 2400000" required />

        <div class="grid gap-4 sm:grid-cols-2">
            <x-form.select name="status" id="status-pencairan" label="Status">
                @foreach ($daftarStatus as $status)
                    <option value="{{ $status->value }}" @selected(old('status', 'menunggu') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-form.select>

            <x-form.field name="tgl_cair" label="Tanggal cair" type="date" />
        </div>

        <div class="flex justify-end gap-3 pt-2">
            <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
            <x-button>Simpan</x-button>
        </div>
    </form>
</x-modal>
