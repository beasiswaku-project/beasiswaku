@props([
    'title' => null,
    'breadcrumbs' => [],
])

<x-layouts.base :title="$title" class="[&_:is(h1,h2)]:font-display">
    <div class="flex min-h-screen">
        <x-layouts.app.sidebar />

        <div class="flex min-w-0 flex-1 flex-col">
            <x-layouts.app.header :breadcrumbs="$breadcrumbs" />

            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:px-6 lg:px-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</x-layouts.base>
