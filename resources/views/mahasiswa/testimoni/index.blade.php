@use('App\Models\Testimoni')

<x-layouts.app title="Testimoni" :breadcrumbs="['Mahasiswa', 'Beasiswa saya', 'Testimoni']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Beasiswa saya</h1>
    <p class="mt-2 text-slate-500">Ceritakan pengalamanmu agar calon pendaftar lebih percaya diri. Testimoni tampil di halaman publik setelah disetujui Admin.</p>

    <x-penerimaan.tabs class="mt-8" />

    <x-flash class="mt-6" />

    @forelse ($penerima as $item)
        <section class="mt-6 rounded-3xl border border-blue-100 bg-white shadow-glow p-5" aria-labelledby="testimoni-{{ $item->id }}-title">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 id="testimoni-{{ $item->id }}-title" class="font-semibold">{{ $item->pendaftaran->program->judul }}</h2>
                @if ($item->testimoni)
                    <x-testimoni.status-badge :testimoni="$item->testimoni" />
                @endif
            </div>

            <form
                method="POST"
                action="{{ $item->testimoni ? route('mahasiswa.testimoni.update', $item->testimoni) : route('mahasiswa.testimoni.store') }}"
                class="mt-4 space-y-4"
                novalidate
            >
                @csrf
                @if ($item->testimoni)
                    @method('PUT')
                @else
                    <input type="hidden" name="penerima_id" value="{{ $item->id }}">
                @endif

                <x-form.textarea
                    name="isi"
                    :id="'isi-'.$item->id"
                    label="Testimoni"
                    rows="5"
                    maxlength="2000"
                    :value="$item->testimoni?->isi"
                    placeholder="Minimal {{ Testimoni::PANJANG_MINIMUM }} karakter"
                />

                <div class="flex flex-wrap items-center gap-3">
                    <x-button>{{ $item->testimoni ? 'Simpan perubahan' : 'Kirim testimoni' }}</x-button>
                    @if ($item->testimoni)
                        <p class="text-sm text-slate-500">Perubahan akan dimoderasi ulang sebelum tampil.</p>
                    @endif
                </div>
            </form>

            @if ($item->testimoni)
                <form method="POST" action="{{ route('mahasiswa.testimoni.destroy', $item->testimoni) }}" class="mt-3" data-confirm="Hapus testimoni ini?">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700">Hapus testimoni</button>
                </form>
            @endif
        </section>
    @empty
        <section class="mt-6 rounded-3xl border border-blue-100 bg-white shadow-glow px-5 py-12 text-center text-sm text-slate-500">
            Testimoni dapat ditulis setelah kamu ditetapkan sebagai penerima beasiswa.
        </section>
    @endforelse
</x-layouts.app>
