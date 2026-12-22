<section class="relative overflow-hidden border-b border-blue-100 bg-blue-50 px-4 py-16 sm:px-6 lg:py-20">
    <div class="relative mx-auto grid max-w-6xl items-center gap-12 lg:grid-cols-2">
        <div class="text-center lg:text-left">
            <p class="inline-flex animate-pop items-center gap-2 rounded-full border border-blue-200 bg-white py-1 pr-4 pl-1 text-sm font-medium text-blue-700">
                <span class="grid size-6 place-items-center rounded-full bg-blue-100 text-xs font-bold text-blue-700">10</span>
                SDG 10 · Mengurangi Kesenjangan
            </p>

            <h1 class="mt-6 animate-pop text-4xl leading-tight tracking-tight text-ink [animation-delay:80ms] sm:text-5xl">
                Beasiswa impianmu,
                <span class="whitespace-nowrap text-blue-600">lebih adil</span>
                &amp; tanpa ribet!
            </h1>

            <p class="mx-auto mt-5 max-w-xl animate-pop text-lg text-slate-600 [animation-delay:240ms] lg:mx-0">
                BeasiswaKu mencocokkan profilmu dengan beasiswa yang pas, menilai kebutuhan ekonomi secara transparan,
                dan menemanimu dari daftar sampai lulus.
            </p>

            <div class="mt-8 flex animate-pop flex-wrap justify-center gap-3 [animation-delay:360ms] lg:justify-start">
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

            <div class="mt-6 flex animate-pop justify-center [animation-delay:480ms] lg:justify-start">
                <p class="text-sm text-slate-600">
                    Gratis untuk mahasiswa
                    <span class="font-semibold text-ink">D3, D4, S1, dan S2</span>
                </p>
            </div>
        </div>

        <div class="relative mx-auto aspect-square w-full max-w-md lg:max-w-lg">
            {{-- WebGL hero (resources/js/three/scenes/hero.js). Mounted only when WebGL and motion are available. --}}
            <div class="scene-3d" data-scene="hero" data-scene-distance="11"></div>

            {{-- Static fallback: a CSS-only orb, faded out once the 3D scene is ready. --}}
            <div class="pointer-events-none absolute inset-0" data-scene-fallback aria-hidden="true">
                <div class="absolute inset-0 m-auto size-72 rounded-full bg-radial-[at_30%_30%] from-white via-blue-200 to-blue-400 sm:size-80"></div>
            </div>

            <div class="pointer-events-none absolute bottom-0 left-0 w-32 animate-float sm:w-40">
                <x-landing.maskot class="w-full" />
            </div>

            <p class="card absolute top-4 left-0 rounded-2xl rounded-bl-none px-4 py-2.5 text-sm font-semibold text-ink">
                Halo, aku Uli!<br><span class="text-blue-600">Yuk cari beasiswa!</span>
            </p>

            <div class="card absolute right-0 bottom-10 hidden rounded-2xl px-4 py-3 sm:block">
                <p class="text-xs font-semibold text-slate-500">Kecocokan profil</p>
                <p class="font-display text-3xl font-bold text-blue-600">92%</p>
            </div>
        </div>
    </div>
</section>
