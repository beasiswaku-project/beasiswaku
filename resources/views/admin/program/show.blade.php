<x-layouts.app :title="$program->judul" :breadcrumbs="['Admin', 'Beasiswa', 'Program', $program->judul]">
    <a href="{{ route('admin.program.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke daftar program
    </a>

    <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-display text-3xl font-bold tracking-tight text-ink">{{ $program->judul }}</h1>
                <x-program.status-badge :program="$program" />
            </div>
            <p class="mt-2 text-slate-500">{{ $program->penyedia->nama_penyedia }} · {{ $program->kategori->nama_kategori }} · {{ $program->jenjang->nama_jenjang }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.program.tahap.index', $program) }}" class="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">
                <x-icon name="clipboard-check" class="size-4" />
                Tahap seleksi
            </a>

            <a href="{{ route('admin.program.peringkat', $program) }}" class="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">Peringkat</a>

            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50"
                data-dialog-target="program-dialog"
            >
                <x-icon name="pencil" class="size-4" />
                Ubah
            </button>

            <form method="POST" action="{{ route('admin.program.duplikat', $program) }}">
                @csrf
                <x-button variant="secondary">Duplikat</x-button>
            </form>

            <x-program.delete-button :program="$program" :pendaftaran-count="$program->pendaftaran_count" />
        </div>
    </div>

    <x-flash class="mt-6" />

    <dl class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="card rounded-2xl p-5">
            <dt class="text-sm text-slate-500">Kuota</dt>
            <dd class="mt-1 text-2xl font-semibold">{{ $program->kuota }}</dd>
        </div>
        <div class="card rounded-2xl p-5">
            <dt class="text-sm text-slate-500">Pendaftar</dt>
            <dd class="mt-1 text-2xl font-semibold">{{ $program->pendaftaran_count }}</dd>
        </div>
        <div class="card rounded-2xl p-5">
            <dt class="text-sm text-slate-500">Periode</dt>
            <dd class="mt-1 font-semibold">{{ $program->tgl_buka?->translatedFormat('j M Y') ?? '–' }} – {{ $program->deadline?->translatedFormat('j M Y') ?? '–' }}</dd>
        </div>
        <div class="card rounded-2xl p-5">
            <dt class="text-sm text-slate-500">Konfigurasi penilaian</dt>
            <dd class="mt-1 font-semibold">Versi {{ $program->konfigurasi->versi }}</dd>
        </div>
    </dl>

    <section class="mt-6 card rounded-2xl p-5" aria-labelledby="status-title">
        <h2 id="status-title" class="font-semibold">Status program</h2>
        <p class="mt-1 text-sm text-slate-500">Hanya program berstatus Dibuka yang tampil di katalog mahasiswa.</p>

        <form method="POST" action="{{ route('admin.program.status', $program) }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
            @csrf
            @method('PATCH')

            <x-form.select name="status" label="Ubah status" class="sm:w-60">
                @foreach ($daftarStatus as $status)
                    <option value="{{ $status->value }}" @selected(old('status', $program->status->value) === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-form.select>

            @if ($program->persyaratan->isEmpty() && $program->status !== \App\Enums\StatusProgram::Dibuka)
                <x-form.checkbox name="tanpa_syarat" label="Buka tanpa persyaratan" description="Program akan terbuka umum." :checked="false" />
            @endif

            <x-button variant="secondary">Simpan status</x-button>
        </form>
    </section>

    <x-program.persyaratan :program="$program" :daftar-jenis="$daftarJenisPersyaratan" class="mt-6" />

    @if ($program->pendaftaran_count === 0 && $programSumber->isNotEmpty())
        <form method="POST" action="{{ route('admin.program.persyaratan.salin', $program) }}" class="mt-4 card flex flex-col gap-3 rounded-2xl p-5 sm:flex-row sm:items-end">
            @csrf
            <x-form.select name="sumber_id" label="Salin syarat dari program lain" placeholder="Pilih program" class="sm:w-80" required>
                @foreach ($programSumber as $sumber)
                    <option value="{{ $sumber->id }}">{{ $sumber->judul }}</option>
                @endforeach
            </x-form.select>
            <x-button variant="secondary">Salin syarat</x-button>
        </form>
    @endif

    <x-modal id="program-dialog" title="Ubah program" :data-open-on-load="$errors->hasAny(['judul', 'penyedia_id', 'kategori_id', 'jenjang_id', 'kuota', 'tgl_buka', 'deadline'])">
        <form method="POST" action="{{ route('admin.program.update', $program) }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            @method('PUT')

            <x-program.form-fields :daftar-penyedia="$daftarPenyedia" :daftar-kategori="$daftarKategori" :daftar-jenjang="$daftarJenjang" :program="$program" />

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Simpan</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
