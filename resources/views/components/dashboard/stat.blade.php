@props(['label', 'value', 'keterangan' => null])

{{-- A statistic tile that tilts towards the pointer; the figure sits on a higher 3D layer than its label. --}}
<div {{ $attributes->class('card-3d rounded-3xl p-5') }} data-tilt data-tilt-max="10">
    <dt class="text-sm text-slate-500" data-depth style="--depth: 10">{{ $label }}</dt>
    <dd class="mt-1 font-display text-3xl font-bold tracking-tight text-ink tabular-nums [text-shadow:0_3px_0_var(--color-clay-100)]" data-depth style="--depth: 30">{{ $value }}</dd>
    @if ($keterangan)
        <dd class="mt-1 text-xs text-slate-500" data-depth style="--depth: 16">{{ $keterangan }}</dd>
    @endif
</div>
