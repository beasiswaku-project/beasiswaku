<section class="px-4 pb-20 sm:px-6">
    <div class="mx-auto max-w-6xl rounded-2xl border border-blue-100 bg-blue-50 px-6 py-12 text-center" data-reveal>
        <div>
            <x-landing.maskot class="mx-auto w-24 animate-float" />
            <h2 class="mt-5 text-3xl tracking-tight text-ink sm:text-4xl">Siap menjemput <span class="text-blue-600">beasiswamu?</span></h2>
            <p class="mx-auto mt-4 max-w-xl text-lg text-slate-600">Buat akun sekarang, lengkapi profil, dan biarkan BeasiswaKu menunjukkan beasiswa yang paling cocok untukmu.</p>

            <div class="mt-8 flex flex-wrap justify-center gap-3">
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
