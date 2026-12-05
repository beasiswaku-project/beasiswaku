@props(['tahap'])

<span {{ $attributes->class(['inline-flex rounded-md px-2 py-0.5 text-xs font-medium', $tahap->status->badgeClass()]) }}>{{ $tahap->status->label() }}</span>
