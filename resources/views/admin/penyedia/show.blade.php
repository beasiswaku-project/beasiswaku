<x-layouts.app :title="$penyedia->nama_penyedia" :breadcrumbs="['Admin', 'Beasiswa', 'Penyedia', $penyedia->nama_penyedia]">
    <a href="{{ route('admin.penyedia.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke daftar penyedia
    </a>

    <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-bold tracking-tight text-ink">{{ $penyedia->nama_penyedia }}</h1>
            <p class="mt-2 text-slate-500">{{ $penyedia->jenis->label() }}</p>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="button"
                class="inline-flex items-center gap-2 rounded-xl border border-blue-100 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50"
                data-dialog-target="penyedia-dialog"
            >
                <x-icon name="pencil" class="size-4" />
                Ubah
            </button>

            <x-penyedia.delete-button :penyedia="$penyedia" :programs-count="$penyedia->programs_count" />
        </div>
    </div>

    <x-flash class="mt-6" />

    <dl class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="card rounded-2xl p-5">
            <dt class="text-sm text-slate-500">Kontak</dt>
            <dd class="mt-1 font-semibold">{{ $penyedia->kontak ?? '–' }}</dd>
        </div>
        <div class="card rounded-2xl p-5">
            <dt class="text-sm text-slate-500">Alamat</dt>
            <dd class="mt-1 font-semibold">{{ $penyedia->alamat ?? '–' }}</dd>
        </div>
        <div class="card rounded-2xl p-5">
            <dt class="text-sm text-slate-500">Program beasiswa</dt>
            <dd class="mt-1 text-2xl font-semibold">{{ $penyedia->programs_count }}</dd>
        </div>
    </dl>

    <section class="mt-6 card rounded-2xl p-5" aria-labelledby="program-title">
        <h2 id="program-title" class="font-semibold">Daftar program</h2>
        <ul class="mt-3 divide-y divide-blue-50 text-sm">
            @forelse ($penyedia->programs as $program)
                <li class="flex items-center justify-between gap-4 py-3">
                    <a href="{{ route('admin.program.show', $program) }}" class="font-medium hover:text-blue-600">{{ $program->judul }}</a>
                    <x-program.status-badge :program="$program" />
                </li>
            @empty
                <li class="py-3 text-slate-500">Penyedia ini belum memiliki program.</li>
            @endforelse
        </ul>
    </section>

    <x-modal id="penyedia-dialog" title="Ubah penyedia" :data-open-on-load="$errors->any()">
        <form method="POST" action="{{ route('admin.penyedia.update', $penyedia) }}" class="space-y-5 px-6 py-5" novalidate>
            @csrf
            @method('PUT')

            <x-penyedia.form-fields :daftar-jenis="$daftarJenis" :penyedia="$penyedia" />

            <div class="flex justify-end gap-3 pt-2">
                <x-button variant="secondary" type="button" data-dialog-close>Batal</x-button>
                <x-button>Simpan</x-button>
            </div>
        </form>
    </x-modal>
</x-layouts.app>
