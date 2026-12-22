@props(['jadwal'])

{{-- Reschedule and cancel buttons for an active appointment; the dialog is <x-jadwal.ubah-dialog />. --}}
@if ($jadwal->isDijadwalkan())
    <div {{ $attributes->class('flex items-center justify-end gap-1') }}>
        <button
            type="button"
            class="rounded-lg p-2 text-slate-700 hover:bg-blue-50"
            aria-label="Jadwalkan ulang"
            title="Jadwalkan ulang"
            data-dialog-target="jadwal-dialog"
            data-action="{{ route('admin.jadwal-wawancara.update', $jadwal) }}"
            data-method="PUT"
            data-fields="{{ json_encode(['jadwal_id' => $jadwal->id, 'tanggal' => $jadwal->tanggal->format('Y-m-d\TH:i'), 'lokasi_atau_link' => $jadwal->lokasi_atau_link, 'status' => $jadwal->status->value]) }}"
        >
            <x-icon name="pencil" class="size-4" />
        </button>

        <form method="POST" action="{{ route('admin.jadwal-wawancara.destroy', $jadwal) }}" data-confirm="Batalkan jadwal wawancara ini?">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-lg p-2 text-red-500 hover:bg-red-50" aria-label="Batalkan jadwal" title="Batalkan">
                <x-icon name="x" class="size-4" />
            </button>
        </form>
    </div>
@endif
