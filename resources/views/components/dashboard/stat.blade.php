@props(['label', 'value', 'keterangan' => null])

{{-- A statistic tile: label, figure and an optional note. --}}
<div {{ $attributes->class('card rounded-2xl p-5') }}>
    <dt class="text-sm text-slate-500">{{ $label }}</dt>
    <dd class="mt-1 font-display text-3xl font-bold tracking-tight text-ink tabular-nums">{{ $value }}</dd>
    @if ($keterangan)
        <dd class="mt-1 text-xs text-slate-500">{{ $keterangan }}</dd>
    @endif
</div>
