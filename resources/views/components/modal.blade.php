@props(['id', 'title'])

<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->class('m-auto w-full max-w-lg rounded-3xl bg-white p-0 shadow-glow backdrop:bg-ink/40 backdrop:backdrop-blur-sm') }}
>
    <div class="flex items-center justify-between border-b border-blue-100 px-6 py-4">
        <h2 id="{{ $id }}-title" class="font-display text-xl font-bold text-ink" data-dialog-title>{{ $title }}</h2>
        <button type="button" class="rounded-full p-1.5 text-slate-500 hover:bg-blue-50 hover:text-blue-600" data-dialog-close aria-label="Tutup">
            <x-icon name="x" class="size-4" />
        </button>
    </div>

    {{ $slot }}
</dialog>
