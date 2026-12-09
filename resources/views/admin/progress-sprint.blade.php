<x-layouts.app title="Progress Sprint 1" :breadcrumbs="['Admin', 'Progress Sprint 1']">
    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 text-sm font-medium text-slate-500 hover:text-slate-900">
        <x-icon name="chevron-left" class="size-4" />
        Kembali ke dashboard
    </a>

    <h1 class="mt-4 font-display text-3xl font-bold tracking-tight text-ink">Progress Sprint 1</h1>
    <p class="mt-2 text-slate-500">Ringkasan Product Backlog Item yang sudah selesai dan masuk ke branch <code class="rounded bg-slate-100 px-1.5 py-0.5 text-sm">develop</code>.</p>

    <dl class="mt-8 grid gap-4 sm:grid-cols-3">
        <div class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
            <dt class="text-sm text-slate-500">PBI selesai</dt>
            <dd class="mt-1 text-2xl font-semibold">{{ count($pbiList) }} / {{ count($pbiList) }}</dd>
        </div>
        <div class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
            <dt class="text-sm text-slate-500">Anggota terlibat</dt>
            <dd class="mt-1 text-2xl font-semibold">{{ $anggota->count() }}</dd>
            <p class="mt-1 text-sm text-slate-500">{{ $anggota->join(', ') }}</p>
        </div>
        <div class="rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
            <dt class="text-sm text-slate-500">Status sprint</dt>
            <dd class="mt-1 inline-flex items-center gap-1.5 text-2xl font-semibold text-green-600">
                <x-icon name="check" class="size-6" />
                Selesai
            </dd>
        </div>
    </dl>

    <section class="mt-8 grid gap-4 lg:grid-cols-2">
        @foreach ($pbiList as $pbi)
            <article class="flex flex-col rounded-3xl border border-blue-100 bg-white shadow-glow p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold tracking-wide text-blue-600 uppercase">{{ $pbi['kode'] }} · {{ $pbi['pic'] }}</p>
                        <h2 class="mt-1 text-lg font-semibold">{{ $pbi['judul'] }}</h2>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                        <x-icon name="check" class="size-3.5" />
                        Selesai
                    </span>
                </div>

                <p class="mt-2 text-sm text-slate-500">{{ $pbi['ringkasan'] }}</p>

                <ul class="mt-3 space-y-1.5 text-sm">
                    @foreach ($pbi['fitur'] as $fitur)
                        <li class="flex gap-2">
                            <x-icon name="chevron-right" class="mt-0.5 size-4 text-slate-400" />
                            <span>{{ $fitur }}</span>
                        </li>
                    @endforeach
                </ul>

                @if ($pbi['route'])
                    <a href="{{ route($pbi['route']) }}" class="mt-4 inline-flex items-center gap-1 self-start text-sm font-semibold text-blue-600 hover:text-blue-700">
                        Buka halaman
                        <x-icon name="arrow-right" class="size-4" />
                    </a>
                @endif
            </article>
        @endforeach
    </section>
</x-layouts.app>
