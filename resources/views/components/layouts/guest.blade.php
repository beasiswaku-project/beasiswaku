@props(['title' => null])

<x-layouts.base :title="$title" class="bg-linear-to-b from-blue-50 via-white to-indigo-50/60 [&_:is(h1,h2)]:font-display">
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="grid-floor"></div>
    </div>

    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6 [perspective:1600px]">
        <div class="card-3d grid w-full max-w-6xl animate-pop overflow-hidden rounded-3xl md:min-h-[640px] md:grid-cols-2">
            {{ $slot }}
        </div>
    </main>
</x-layouts.base>
