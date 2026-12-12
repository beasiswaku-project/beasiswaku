@props(['label', 'value', 'keterangan' => null])

<div {{ $attributes->class('rounded-3xl border border-blue-100 bg-white shadow-glow p-5') }}>
    <dt class="text-sm text-slate-500">{{ $label }}</dt>
    <dd class="mt-1 font-display text-3xl font-bold tracking-tight text-ink tabular-nums">{{ $value }}</dd>
    @if ($keterangan)
        <dd class="mt-1 text-xs text-slate-500">{{ $keterangan }}</dd>
    @endif
</div>
