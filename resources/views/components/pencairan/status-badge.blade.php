@props(['pencairan'])

<span {{ $attributes->class(['inline-flex rounded-md px-2 py-0.5 text-xs font-medium', $pencairan->status->badgeClass()]) }}>{{ $pencairan->status->label() }}</span>
