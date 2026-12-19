@php($editingId = old('_form') === 'jadwal-edit' ? old('jadwal_id') : null)

<x-modal id="jadwal-dialog" title="Jadwalkan ulang wawancara" :data-open-on-load="$editingId && $errors->any()">
    <form method="POST" action="{{ $editingId ? route('admin.jadwal-wawancara.update', $editingId) : '#' }}" class="space-y-5 px-6 py-5" novalidate>
        @csrf
        <input type="hidden" name="_method" value="PUT">
        <input type="hidden" name="_form" value="jadwal-edit">
        <input type="hidden" name="jadwal_id" value="{{ $editingId }}">

        <x-form.field name="tanggal" id="tanggal-ubah" label="Tanggal dan jam" type="datetime-local" required />
        <x-form.field name="lokasi_atau_link" id="lokasi-ubah" label="Lokasi atau tautan" maxlength="255" required />

        <x-form.select name="status" id="status-jadwal" label="Status">
            @foreach (\App\Enums\StatusJadwal::dapatDipilihAdmin() as $status)
                <option value="{{ $status->value }}" @selected(old('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </x-form.select>

        <div class="flex justify-end gap-3 pt-2">
            <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
            <x-button>Simpan</x-button>
        </div>
    </form>
</x-modal>
