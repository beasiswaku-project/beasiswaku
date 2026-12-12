@props(['title' => null])

<x-layouts.base :title="$title" class="bg-linear-to-b from-blue-50 via-white to-indigo-50/60 [&_:is(h1,h2)]:font-display">
    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <div class="grid w-full max-w-6xl overflow-hidden rounded-3xl border border-blue-100 bg-white shadow-glow md:min-h-[640px] md:grid-cols-2">
            {{ $slot }}
        </div>
    </main>
</x-layouts.base>
