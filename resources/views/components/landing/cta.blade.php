<section class="px-4 pb-24">
    <div class="relative mx-auto max-w-5xl overflow-hidden rounded-[3rem] border-[3px] border-ink bg-sunny px-6 py-14 text-center shadow-[0_10px_0_0_var(--color-ink)] sm:px-14" data-reveal>
        <x-landing.sticker name="sparkle" class="absolute top-8 left-8 size-10 animate-spin-slow" />
        <x-landing.sticker name="heart" class="absolute right-10 bottom-10 size-12 animate-wiggle" />
        <x-landing.sticker name="coin" class="absolute top-10 right-16 hidden size-12 animate-float sm:block" />

        <x-landing.maskot class="mx-auto w-28 animate-float" />
        <h2 class="mt-6 text-4xl font-black tracking-tight text-ink sm:text-5xl">Siap menjemput beasiswamu?</h2>
        <p class="mx-auto mt-4 max-w-xl text-lg font-semibold text-ink/75">Buat akun sekarang, lengkapi profil, dan biarkan BeasiswaKu menunjukkan beasiswa yang paling cocok untukmu.</p>

        <div class="mt-9 flex flex-wrap justify-center gap-4">
            @auth
                <x-landing.button :href="route(auth()->user()->role->homeRoute())" color="bubblegum">
                    Buka Dashboard <x-icon name="arrow-right" class="size-5" />
                </x-landing.button>
            @else
                <x-landing.button :href="route('register')" color="bubblegum">
                    Daftar Gratis <x-icon name="arrow-right" class="size-5" />
                </x-landing.button>
                <x-landing.button :href="route('login')" color="white">Aku sudah punya akun</x-landing.button>
            @endauth
        </div>
    </div>
</section>
