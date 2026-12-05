<x-layouts.app title="Jadwal wawancara" :breadcrumbs="['Mahasiswa', 'Pendaftaran', 'Jadwal wawancara']">
    <h1 class="text-3xl font-semibold tracking-tight">Pendaftaran saya</h1>
    <p class="mt-2 text-gray-500">Jadwal wawancara muncul di sini setelah dokumen wajibmu dinyatakan valid.</p>

    <x-pendaftaran.tabs class="mt-8" />

    <section class="mt-6 overflow-hidden rounded-xl border border-gray-200 bg-white">
        <ul class="divide-y divide-gray-100">
            @forelse ($jadwal as $item)
                <li class="flex flex-col gap-2 px-5 py-4 text-sm sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="font-medium">{{ $item->pendaftaran->program->judul }}</p>
                        <p class="text-gray-500">{{ $item->pendaftaran->program->penyedia->nama_penyedia }}</p>
                    </div>
                    <div class="sm:text-right">
                        <div class="flex items-center gap-2 sm:justify-end">
                            <span class="font-medium">{{ $item->tanggal->translatedFormat('l, j F Y · H:i') }}</span>
                            <x-jadwal.status-badge :jadwal="$item" />
                        </div>
                        <p class="break-all text-gray-500">{{ $item->lokasi_atau_link }}</p>
                    </div>
                </li>
            @empty
                <li class="px-5 py-12 text-center text-gray-500">Belum ada jadwal wawancara.</li>
            @endforelse
        </ul>
    </section>
</x-layouts.app>
