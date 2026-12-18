@props(['title' => null])

<x-layouts.base :title="$title" class="[&_:is(h1,h2)]:font-display">
    <main class="flex min-h-screen items-center justify-center px-4 py-10 sm:px-6">
        <div class="card grid w-full max-w-5xl animate-pop overflow-hidden rounded-2xl md:min-h-[600px] md:grid-cols-2">
            {{ $slot }}
        </div>
    </main>
</x-layouts.base>
