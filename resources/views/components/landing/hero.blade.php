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
                                <stop offset="0" stop-color="#eca88b" />
                                <stop offset="1" stop-color="#e6a395" />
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

        <div class="relative mx-auto aspect-square w-full max-w-md sm:max-w-lg lg:max-w-none">
            {{-- WebGL hero (resources/js/three/scenes/hero.js). Mounted only when WebGL and motion are available. --}}
            <div class="scene-3d" data-scene="hero" data-scene-distance="11"></div>

            {{-- Static fallback: a CSS-only orb with a tilted orbit, faded out once the 3D scene is ready. --}}
            <div class="pointer-events-none absolute inset-0 [perspective:900px]" data-scene-fallback aria-hidden="true">
                <div class="absolute inset-0 m-auto size-72 rounded-full bg-radial-[at_30%_30%] from-clay-200 via-clay-500 to-clay-800 shadow-2xl shadow-clay-900/30 sm:size-80"></div>
                <div class="orbit-ring size-[26rem] max-w-full"></div>
                <div class="orbit-ring size-[20rem] [animation-direction:reverse] [animation-duration:30s]"></div>
            </div>

            <div class="pointer-events-none absolute bottom-0 left-0 w-32 animate-float sm:w-40">
                <x-landing.maskot class="w-full drop-shadow-xl" />
            </div>

            <p class="glass absolute top-4 left-0 animate-wiggle rounded-3xl rounded-bl-none px-4 py-2 text-sm font-bold text-ink shadow-glow">
                Halo, aku Uli!<br><span class="text-blue-600">Yuk cari beasiswa!</span>
            </p>

            <div class="card-3d absolute right-0 bottom-10 hidden rounded-3xl px-4 py-3 sm:block" data-tilt data-tilt-max="14">
                <p class="text-xs font-semibold text-slate-500" data-depth style="--depth: 18">Kecocokan profil</p>
                <p class="font-display text-3xl font-bold text-blue-600" data-depth style="--depth: 34">92%</p>
            </div>
        </div>
    </div>
</section>
