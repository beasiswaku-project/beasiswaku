@props(['pendaftaran'])

@php
    $isDapatDijadwalkan = $pendaftaran->isDokumenWajibValid()
        && $pendaftaran->jadwalWawancara->doesntContain(fn ($jadwal): bool => $jadwal->isDijadwalkan());
@endphp

{{-- Interview appointments on the admin registration detail page (PBI-15). --}}
<section {{ $attributes->class('overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow') }} aria-labelledby="jadwal-title">
    <div class="border-b border-blue-100 p-5">
        <h2 id="jadwal-title" class="font-semibold">Jadwal wawancara</h2>
        <p class="mt-1 text-sm text-slate-500">
            @if ($pendaftaran->isDokumenWajibValid())
                Semua dokumen wajib sudah valid, pendaftar dapat dijadwalkan wawancara.
            @else
                Wawancara dapat dijadwalkan setelah semua dokumen wajib valid.
            @endif
        </p>
    </div>

    <ul class="divide-y divide-blue-50">
        @forelse ($pendaftaran->jadwalWawancara as $jadwal)
            <li class="flex items-center justify-between gap-4 px-5 py-4 text-sm">
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="font-medium">{{ $jadwal->tanggal->translatedFormat('l, j F Y · H:i') }}</span>
                        <x-jadwal.status-badge :jadwal="$jadwal" />
                    </div>
                    <p class="text-slate-500">{{ $jadwal->lokasi_atau_link }}</p>
                </div>

                <x-jadwal.aksi :jadwal="$jadwal" />
            </li>
        @empty
            <li class="px-5 py-8 text-center text-sm text-slate-500">Belum ada jadwal wawancara.</li>
        @endforelse
    </ul>

    @if ($isDapatDijadwalkan)
        <form method="POST" action="{{ route('admin.jadwal-wawancara.store') }}" class="grid gap-4 border-t border-blue-100 p-5 sm:grid-cols-[1fr_2fr_auto] sm:items-end" novalidate>
            @csrf
            <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->id }}">

            <x-form.field name="tanggal" label="Tanggal dan jam" type="datetime-local" required />
            <x-form.field name="lokasi_atau_link" label="Lokasi atau tautan" maxlength="255" placeholder="Ruang rapat lt. 2 atau https://..." required />
            <x-button>Jadwalkan</x-button>
        </form>
    @endif

    @error('pendaftaran_id')
        <p class="border-t border-blue-100 px-5 py-3 text-sm text-red-600">{{ $message }}</p>
    @enderror
</section>

<x-jadwal.ubah-dialog />
