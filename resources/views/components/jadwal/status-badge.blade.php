@props(['jadwal'])

<span {{ $attributes->class(['inline-flex rounded-md px-2 py-0.5 text-xs font-medium', $jadwal->status->badgeClass()]) }}>{{ $jadwal->status->label() }}</span>
