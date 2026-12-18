@php
    $menu = [
        '#fitur' => 'Fitur',
        '#program' => 'Beasiswa',
        '#cara-kerja' => 'Cara Kerja',
        '#faq' => 'FAQ',
    ];
@endphp

<header class="sticky top-0 z-40 border-b border-blue-100 bg-white/90 px-4 backdrop-blur sm:px-6">
    <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" aria-label="{{ config('app.name') }} beranda">
            <x-landing.logo />
        </a>

        <ul class="hidden items-center gap-1 font-medium text-slate-600 md:flex">
            @foreach ($menu as $href => $label)
                <li>
                    <a href="{{ $href }}" class="rounded-xl px-4 py-2 transition hover:bg-blue-50 hover:text-blue-600">{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        <div class="hidden items-center gap-2 md:flex">
            @auth
                <x-landing.button :href="route(auth()->user()->role->homeRoute())" class="px-5 py-2">Ke Dashboard</x-landing.button>
            @else
                <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 font-semibold text-slate-600 transition hover:bg-blue-50 hover:text-blue-600">Masuk</a>
                <x-landing.button :href="route('register')" class="px-5 py-2">Daftar Gratis</x-landing.button>
            @endauth
        </div>

        {{-- Mobile menu: a native <details> so it works without JavaScript. --}}
        <details class="group relative md:hidden">
            <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-xl border border-blue-100 bg-blue-50 [&::-webkit-details-marker]:hidden" aria-label="Buka menu">
                <span class="flex w-5 flex-col gap-1">
                    <span class="h-0.5 rounded-full bg-blue-700 transition group-open:translate-y-1.5 group-open:rotate-45"></span>
                    <span class="h-0.5 rounded-full bg-blue-700 transition group-open:opacity-0"></span>
                    <span class="h-0.5 rounded-full bg-blue-700 transition group-open:-translate-y-1.5 group-open:-rotate-45"></span>
                </span>
            </summary>

            <div class="card absolute top-14 right-0 w-64 animate-pop rounded-2xl p-3">
                <ul class="flex flex-col font-semibold text-slate-700">
                    @foreach ($menu as $href => $label)
                        <li><a href="{{ $href }}" class="block rounded-xl px-4 py-2.5 hover:bg-blue-50 hover:text-blue-600">{{ $label }}</a></li>
                    @endforeach
                </ul>

                <div class="mt-3 flex flex-col gap-2 border-t border-blue-100 pt-3">
                    @auth
                        <x-landing.button :href="route(auth()->user()->role->homeRoute())" class="py-2">Ke Dashboard</x-landing.button>
                    @else
                        <x-landing.button :href="route('login')" variant="secondary" class="py-2">Masuk</x-landing.button>
                        <x-landing.button :href="route('register')" class="py-2">Daftar Gratis</x-landing.button>
                    @endauth
                </div>
            </div>
        </details>
    </nav>
</header>
