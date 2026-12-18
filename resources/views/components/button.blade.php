@props(['variant' => 'primary'])

<button {{ $attributes->merge(['type' => 'submit'])->class([
    'inline-flex items-center justify-center gap-2 rounded-xl px-5 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-4 disabled:cursor-not-allowed disabled:opacity-60',
    'bg-blue-600 text-white transition hover:bg-blue-700 focus:ring-blue-100' => $variant === 'primary',
    'border border-blue-100 bg-white text-blue-700 hover:bg-blue-50 focus:ring-blue-100' => $variant === 'secondary',
]) }}>
    {{ $slot }}
</button>
