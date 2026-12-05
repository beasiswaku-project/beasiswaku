<section class="px-4 pb-24">
    <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[3rem] bg-linear-to-br from-sky-100 via-blue-100 to-indigo-200 px-6 py-14 text-center shadow-glow sm:px-14" data-reveal>
        <div class="pointer-events-none absolute -top-20 left-1/4 size-72 animate-blob bg-white/70 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -right-16 -bottom-20 size-72 animate-blob bg-indigo-300/50 blur-3xl [animation-delay:-6s]" aria-hidden="true"></div>

        <x-landing.sticker name="sparkle" class="absolute top-8 left-8 size-10 animate-spin-slow" />
        <x-landing.sticker name="heart" class="absolute right-10 bottom-10 size-12 animate-wiggle" />
        <x-landing.sticker name="coin" class="absolute top-10 right-16 hidden size-12 animate-float sm:block" />

        <div class="relative">
            <x-landing.maskot class="mx-auto w-28 animate-float" />
            <h2 class="mt-6 text-4xl tracking-tight text-ink sm:text-5xl">Siap menjemput <span class="text-gradient">beasiswamu?</span></h2>
            <p class="mx-auto mt-4 max-w-xl text-lg text-slate-600">Buat akun sekarang, lengkapi profil, dan biarkan BeasiswaKu menunjukkan beasiswa yang paling cocok untukmu.</p>

            <div class="mt-9 flex flex-wrap justify-center gap-4">
                @auth
                    <x-landing.button :href="route(auth()->user()->role->homeRoute())">
                        Buka Dashboard <x-icon name="arrow-right" class="size-5" />
                    </x-landing.button>
                @else
                    <x-landing.button :href="route('register')">
                        Daftar Gratis <x-icon name="arrow-right" class="size-5" />
                    </x-landing.button>
                    <x-landing.button :href="route('login')" variant="secondary">Aku sudah punya akun</x-landing.button>
                @endauth
            </div>
        </div>
    </div>
</section>
