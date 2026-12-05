@props(['label', 'persen', 'nilai' => null])

{{-- A horizontal bar for a percentage, with the value as text so it does not rely on colour alone. --}}
<div {{ $attributes }}>
    <div class="flex items-baseline justify-between gap-3 text-sm">
        <span class="truncate">{{ $label }}</span>
        <span class="shrink-0 font-medium tabular-nums">{{ $nilai ?? number_format((float) $persen, 1, ',', '.').'%' }}</span>
    </div>
    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-gray-100" role="presentation">
        <div class="h-full rounded-full bg-blue-500" style="width: {{ min(100, max(0, (float) $persen)) }}%"></div>
    </div>
</div>
