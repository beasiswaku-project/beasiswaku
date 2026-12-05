@props(['laporan'])

<span {{ $attributes->class(['inline-flex rounded-md px-2 py-0.5 text-xs font-medium', $laporan->status_review->badgeClass()]) }}>{{ $laporan->status_review->label() }}</span>
