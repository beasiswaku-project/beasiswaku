@props(['testimoni'])

<span {{ $attributes->class(['inline-flex rounded-md px-2 py-0.5 text-xs font-medium', $testimoni->status_moderasi->badgeClass()]) }}>{{ $testimoni->status_moderasi->label() }}</span>
