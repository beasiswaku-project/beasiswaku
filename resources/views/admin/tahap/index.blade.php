<x-layouts.app :title="'Tahap seleksi · '.$program->judul" :breadcrumbs="['Admin', 'Beasiswa', 'Program', $program->judul, 'Tahap seleksi']">
    <a href="{{ route('admin.program.show', $program) }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke program
    </a>

    <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-ink">Tahap seleksi</h1>
    <p class="mt-2 text-slate-500">{{ $program->judul }} · {{ $program->penyedia->nama_penyedia }}</p>

    <x-flash class="mt-6" />

    <section class="mt-6 overflow-hidden card rounded-2xl" aria-labelledby="tahap-title">
        <div class="border-b border-blue-100 p-5">
            <h2 id="tahap-title" class="font-semibold">Tahap program</h2>
            <p class="mt-1 text-sm text-slate-500">Status tahap hanya bisa maju: Belum aktif → Aktif → Selesai. Nilai hanya dapat diinput pada tahap yang sudah aktif.</p>
        </div>

        <ul class="divide-y divide-blue-50">
            @forelse ($program->tahapSeleksi as $tahap)
                <li class="flex flex-col gap-4 px-5 py-4 lg:flex-row lg:items-end lg:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="font-medium">{{ $tahap->urutan }}. {{ $tahap->nama_tahap->label() }}</span>
                            <x-tahap.status-badge :tahap="$tahap" />
                        </div>
                        <p class="mt-1 text-sm text-slate-500">{{ $tahap->nama_tahap->deskripsi() }}</p>
                    </div>

                    <div class="flex flex-wrap items-end gap-3">
                        <form method="POST" action="{{ route('admin.tahap.update', $tahap) }}" class="flex flex-wrap items-end gap-3">
                            @csrf
                            @method('PUT')

                            <x-form.field name="urutan" :id="'urutan-'.$tahap->id" label="Urutan" type="number" min="1" max="10" :value="$tahap->urutan" class="w-24" />

                            <x-form.select name="status" :id="'status-'.$tahap->id" label="Status" class="w-40">
                                @foreach ($daftarStatus as $status)
                                    <option value="{{ $status->value }}" @selected($tahap->status === $status) @disabled(! $tahap->status->isDapatDiubahKe($status))>{{ $status->label() }}</option>
                                @endforeach
                            </x-form.select>

                            <x-button variant="secondary">Simpan</x-button>
                        </form>

                        @if ($tahap->isDeletable())
                            <form method="POST" action="{{ route('admin.tahap.destroy', $tahap) }}" data-confirm="Hapus tahap {{ $tahap->nama_tahap->label() }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg p-2.5 text-red-500 hover:bg-red-50" aria-label="Hapus tahap {{ $tahap->nama_tahap->label() }}" title="Hapus">
                                    <x-icon name="trash" class="size-4" />
                                </button>
                            </form>
                        @endif
                    </div>
                </li>
            @empty
                <li class="px-5 py-10 text-center text-sm text-slate-500">Belum ada tahap seleksi. Tambahkan tahap administrasi untuk mulai menilai pendaftar.</li>
            @endforelse
        </ul>
    </section>

    @if ($tahapTersedia)
        <section class="mt-6 card rounded-2xl p-5" aria-labelledby="tambah-title">
            <h2 id="tambah-title" class="font-semibold">Tambah tahap</h2>
            <p class="mt-1 text-sm text-slate-500">Tahap baru berstatus Belum aktif. Ubah statusnya ke Aktif saat penilaian dimulai.</p>

            <form method="POST" action="{{ route('admin.program.tahap.store', $program) }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                @csrf

                <x-form.select name="nama_tahap" label="Tahap" placeholder="Pilih tahap" class="sm:w-60" required>
                    @foreach ($tahapTersedia as $nama)
                        <option value="{{ $nama->value }}" @selected(old('nama_tahap') === $nama->value)>{{ $nama->label() }}</option>
                    @endforeach
                </x-form.select>

                <x-button>Tambah tahap</x-button>
            </form>
        </section>
    @endif
</x-layouts.app>
