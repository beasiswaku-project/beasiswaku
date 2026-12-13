@props(['label', 'persen', 'nilai' => null])

{{-- A horizontal bar for a percentage, with the value as text so it does not rely on colour alone. --}}
<div {{ $attributes }}>
    <div class="flex items-baseline justify-between gap-3 text-sm">
        <span class="truncate">{{ $label }}</span>
        <span class="shrink-0 font-medium tabular-nums">{{ $nilai ?? number_format((float) $persen, 1, ',', '.').'%' }}</span>
    </div>
    {{-- Recessed track with a rounded, lit fill so the bar reads as a physical tube. --}}
    <div class="mt-1.5 h-3 overflow-hidden rounded-full bg-blue-50 shadow-[inset_0_2px_3px_rgb(107_52_35/0.15)]" role="presentation">
        <div class="relative h-full rounded-full bg-linear-to-r from-blue-500 to-indigo-500 shadow-[inset_0_-2px_0_rgb(0_0_0/0.15)] transition-[width] duration-700" style="width: {{ min(100, max(0, (float) $persen)) }}%">
            <span class="absolute inset-x-1 top-0.5 h-1 rounded-full bg-white/40"></span>
        </div>
    </div>
</div>
