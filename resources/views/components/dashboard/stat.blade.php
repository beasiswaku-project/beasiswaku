@props(['label', 'value', 'keterangan' => null])

<div {{ $attributes->class('rounded-xl border border-gray-200 bg-white p-5') }}>
    <dt class="text-sm text-gray-500">{{ $label }}</dt>
    <dd class="mt-1 text-2xl font-semibold tabular-nums">{{ $value }}</dd>
    @if ($keterangan)
        <dd class="mt-1 text-xs text-gray-500">{{ $keterangan }}</dd>
    @endif
</div>
