@props([
    'title' => null,
    'breadcrumbs' => [],
])

<x-layouts.base :title="$title" class="bg-linear-to-b from-blue-50 via-white to-indigo-50/60 [&_:is(h1,h2)]:font-display">
    {{-- Soft background blobs and a receding perspective grid echoing the landing page hero. --}}
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="grid-floor opacity-60"></div>
        <div class="absolute -top-32 -right-24 size-96 animate-blob bg-sky-200/40 blur-3xl"></div>
        <div class="absolute -bottom-32 left-1/3 size-96 animate-blob bg-indigo-200/40 blur-3xl [animation-delay:-7s]"></div>
    </div>

    <div class="flex min-h-screen gap-4 lg:p-4">
        <x-layouts.app.sidebar />

        <div class="flex min-w-0 flex-1 flex-col">
            <x-layouts.app.header :breadcrumbs="$breadcrumbs" />

            <main class="flex-1 px-4 py-8 sm:px-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.base>
