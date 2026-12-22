@props(['penerima'])

<span {{ $attributes->class(['inline-flex rounded-md px-2 py-0.5 text-xs font-medium', $penerima->status->badgeClass()]) }}>{{ $penerima->status->label() }}</span>
