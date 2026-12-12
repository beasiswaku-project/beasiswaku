<section class="relative overflow-hidden px-4 pt-14 pb-24 sm:pt-20">
    {{-- Soft morphing blobs that blend into the page background --}}
    <div class="pointer-events-none absolute -top-24 -left-24 size-96 animate-blob bg-linear-to-br from-blue-300/60 to-sky-200/40 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute top-40 -right-24 size-[28rem] animate-blob bg-linear-to-br from-indigo-300/50 to-violet-200/40 blur-3xl [animation-delay:-5s]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-32 left-1/3 size-80 animate-blob bg-linear-to-br from-sky-300/50 to-cyan-200/40 blur-3xl [animation-delay:-9s]" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-14 lg:grid-cols-[1.1fr_1fr]">
        <div class="text-center lg:text-left">
            <p class="glass inline-flex animate-pop items-center gap-2 rounded-full px-4 py-1.5 text-sm font-semibold text-blue-700 shadow-glow">
                <span class="grid size-6 place-items-center rounded-full bg-linear-to-br from-blue-500 to-indigo-500 text-xs font-black text-white">10</span>
                SDG 10 · Mengurangi Kesenjangan
            </p>

            <h1 class="mt-7 animate-pop text-5xl leading-[1.05] tracking-tight text-ink [animation-delay:120ms] sm:text-6xl lg:text-7xl">
                Beasiswa impianmu,
                <span class="relative inline-block whitespace-nowrap">
                    <span class="relative z-10">lebih adil</span>
                    <svg class="absolute -bottom-2 left-0 z-0 h-5 w-full" viewBox="0 0 200 20" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="hero-garis" x1="0" x2="1">
                                <stop offset="0" stop-color="#93c5fd" />
                                <stop offset="1" stop-color="#c4b5fd" />
                            </linearGradient>
                        </defs>
                        <path d="M3 14C50 4 150 4 197 12" fill="none" stroke="url(#hero-garis)" stroke-width="10" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="text-gradient">&amp; tanpa ribet!</span>
            </h1>

            <p class="mx-auto mt-6 max-w-xl animate-pop text-lg text-slate-600 [animation-delay:240ms] lg:mx-0">
                BeasiswaKu mencocokkan profilmu dengan beasiswa yang pas, menilai kebutuhan ekonomi secara transparan,
                dan menemanimu dari daftar sampai lulus.
            </p>

            <div class="mt-9 flex animate-pop flex-wrap justify-center gap-4 [animation-delay:360ms] lg:justify-start">
                @auth
                    <x-landing.button :href="route(auth()->user()->role->homeRoute())">
                        Buka Dashboard <x-icon name="arrow-right" class="size-5" />
                    </x-landing.button>
                @else
                    <x-landing.button :href="route('register')">
                        Mulai Cari Beasiswa <x-icon name="arrow-right" class="size-5" />
                    </x-landing.button>
                    <x-landing.button href="#cara-kerja" variant="secondary">Lihat Caranya</x-landing.button>
                @endauth
            </div>

            <div class="mt-10 flex animate-pop items-center justify-center gap-4 [animation-delay:480ms] lg:justify-start">
                <div class="flex -space-x-3">
                    @foreach (['from-sky-300 to-blue-500', 'from-blue-300 to-indigo-500', 'from-indigo-300 to-violet-500', 'from-cyan-300 to-sky-500'] as $gradien)
                        <span class="grid size-10 place-items-center rounded-full bg-linear-to-br ring-4 ring-white {{ $gradien }}">
                            <x-icon name="user" class="size-5 text-white" />
                        </span>
                    @endforeach
                </div>
                <p class="text-left text-sm text-slate-500">
                    Gratis untuk mahasiswa<br>
                    <span class="font-semibold text-ink">D3, D4, S1, dan S2</span>
                </p>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-md">
            <div class="absolute inset-6 animate-spin-slow rounded-[3rem] border-2 border-dashed border-blue-300/60" aria-hidden="true"></div>
            <div class="absolute inset-0 m-auto size-80 rounded-full bg-linear-to-br from-sky-200 via-blue-200 to-indigo-300 opacity-80 blur-sm sm:size-96" aria-hidden="true"></div>
            <div class="absolute inset-0 m-auto size-64 rounded-full bg-white/50 blur-2xl sm:size-72" aria-hidden="true"></div>

            <div class="relative animate-float">
                <x-landing.maskot class="mx-auto w-64 drop-shadow-xl sm:w-80" />
            </div>

            <p class="glass absolute top-2 -left-2 animate-wiggle rounded-3xl rounded-bl-none px-4 py-2 text-sm font-bold text-ink shadow-glow sm:left-0">
                Halo, aku Uli!<br><span class="text-blue-600">Yuk cari beasiswa!</span>
            </p>

            <x-landing.sticker name="star" class="absolute top-6 right-2 size-12 animate-wiggle" />
            <x-landing.sticker name="coin" class="absolute right-0 bottom-20 size-14 animate-float-slow" />
            <x-landing.sticker name="book" class="absolute bottom-6 left-0 size-14 animate-float [animation-delay:-2s]" />
            <x-landing.sticker name="heart" class="absolute top-1/2 -left-4 size-10 animate-float-slow [animation-delay:-4s]" />
            <x-landing.sticker name="plane" class="absolute -top-6 right-1/3 size-12 animate-float [animation-delay:-3s]" />
        </div>
    </div>
</section>
