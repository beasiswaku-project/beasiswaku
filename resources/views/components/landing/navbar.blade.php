@php
    $menu = [
        '#fitur' => 'Fitur',
        '#program' => 'Beasiswa',
        '#cara-kerja' => 'Cara Kerja',
        '#faq' => 'FAQ',
    ];
@endphp

<header class="sticky top-0 z-40 px-4 pt-4">
    <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 rounded-full border-[3px] border-ink bg-white/90 py-2 pr-2 pl-3 shadow-sticker backdrop-blur" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" aria-label="{{ config('app.name') }} beranda">
            <x-landing.logo />
        </a>

        <ul class="hidden items-center gap-1 font-bold text-ink md:flex">
            @foreach ($menu as $href => $label)
                <li>
                    <a href="{{ $href }}" class="rounded-full px-4 py-2 transition hover:bg-sunny/60">{{ $label }}</a>
                </li>
            @endforeach
        </ul>

        <div class="hidden items-center gap-2 md:flex">
            @auth
                <x-landing.button :href="route(auth()->user()->role->homeRoute())" color="mint" class="px-5 py-2">Ke Dashboard</x-landing.button>
            @else
                <a href="{{ route('login') }}" class="rounded-full px-4 py-2 font-bold text-ink transition hover:bg-sky/20">Masuk</a>
                <x-landing.button :href="route('register')" color="bubblegum" class="px-5 py-2">Daftar Gratis</x-landing.button>
            @endauth
        </div>

        {{-- Mobile menu: a native <details> so it works without JavaScript. --}}
        <details class="group relative md:hidden">
            <summary class="grid size-11 cursor-pointer list-none place-items-center rounded-full border-[3px] border-ink bg-sunny [&::-webkit-details-marker]:hidden" aria-label="Buka menu">
                <span class="flex w-5 flex-col gap-1">
                    <span class="h-0.5 rounded-full bg-ink transition group-open:translate-y-1.5 group-open:rotate-45"></span>
                    <span class="h-0.5 rounded-full bg-ink transition group-open:opacity-0"></span>
                    <span class="h-0.5 rounded-full bg-ink transition group-open:-translate-y-1.5 group-open:-rotate-45"></span>
                </span>
            </summary>

            <div class="absolute top-14 right-0 w-64 animate-pop rounded-3xl border-[3px] border-ink bg-white p-3 shadow-sticker">
                <ul class="flex flex-col font-bold text-ink">
                    @foreach ($menu as $href => $label)
                        <li><a href="{{ $href }}" class="block rounded-2xl px-4 py-2.5 hover:bg-sunny/60">{{ $label }}</a></li>
                    @endforeach
                </ul>

                <div class="mt-3 flex flex-col gap-2 border-t-2 border-dashed border-ink/20 pt-3">
                    @auth
                        <x-landing.button :href="route(auth()->user()->role->homeRoute())" color="mint" class="py-2">Ke Dashboard</x-landing.button>
                    @else
                        <x-landing.button :href="route('login')" color="white" class="py-2">Masuk</x-landing.button>
                        <x-landing.button :href="route('register')" color="bubblegum" class="py-2">Daftar Gratis</x-landing.button>
                    @endauth
                </div>
            </div>
        </details>
    </nav>
</header>
