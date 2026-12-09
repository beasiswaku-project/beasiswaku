@props(['label', 'persen', 'nilai' => null])

{{-- A horizontal bar for a percentage, with the value as text so it does not rely on colour alone. --}}
<div {{ $attributes }}>
    <div class="flex items-baseline justify-between gap-3 text-sm">
        <span class="truncate">{{ $label }}</span>
        <span class="shrink-0 font-medium tabular-nums">{{ $nilai ?? number_format((float) $persen, 1, ',', '.').'%' }}</span>
    </div>
    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-blue-50" role="presentation">
        <div class="h-full rounded-full bg-linear-to-r from-blue-500 to-indigo-500" style="width: {{ min(100, max(0, (float) $persen)) }}%"></div>
    </div>
</div>
