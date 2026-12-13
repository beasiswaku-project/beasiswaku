@props(['variant' => 'primary'])

<button {{ $attributes->merge(['type' => 'submit'])->class([
    'inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold transition focus:outline-none focus:ring-4 disabled:cursor-not-allowed disabled:opacity-60',
    'enabled:hover:-translate-y-0.5' => $variant !== 'primary',
    'btn-3d bg-linear-to-r from-blue-500 to-indigo-500 text-white hover:from-blue-600 hover:to-indigo-600 focus:ring-blue-100' => $variant === 'primary',
    'border border-blue-100 bg-white text-blue-700 hover:bg-blue-50 focus:ring-blue-100' => $variant === 'secondary',
]) }}>
    {{ $slot }}
</button>
