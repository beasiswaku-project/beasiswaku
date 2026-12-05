<footer class="relative overflow-hidden rounded-t-[3rem] bg-linear-to-br from-blue-950 via-indigo-950 to-blue-900 px-4 pt-14 pb-8 text-white">
    <div class="pointer-events-none absolute -top-32 left-1/3 size-96 rounded-full bg-blue-500/20 blur-3xl" aria-hidden="true"></div>

    <div class="relative mx-auto flex max-w-6xl flex-col gap-10 md:flex-row md:items-start md:justify-between">
        <div class="max-w-sm">
            <span class="inline-block rounded-full bg-white/95 px-3 py-1.5">
                <x-landing.logo />
            </span>
            <p class="mt-5 text-blue-100/70">Akses beasiswa yang adil untuk mahasiswa dari keluarga kurang mampu. Dibuat untuk mendukung SDG 10.</p>
        </div>

        <nav class="grid grid-cols-2 gap-x-14 gap-y-3 font-semibold text-blue-50" aria-label="Tautan footer">
            <a href="#fitur" class="transition hover:text-sky-300">Fitur</a>
            <a href="#program" class="transition hover:text-sky-300">Beasiswa</a>
            <a href="#cara-kerja" class="transition hover:text-sky-300">Cara Kerja</a>
            <a href="#faq" class="transition hover:text-sky-300">FAQ</a>
            @auth
                <a href="{{ route(auth()->user()->role->homeRoute()) }}" class="transition hover:text-sky-300">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="transition hover:text-sky-300">Masuk</a>
                <a href="{{ route('register') }}" class="transition hover:text-sky-300">Daftar</a>
            @endauth
        </nav>
    </div>

    <div class="relative mx-auto mt-12 flex max-w-6xl flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-sm text-blue-100/60 sm:flex-row">
        <p>&copy; {{ now()->year }} Tim {{ config('app.name') }}</p>
        <p class="flex items-center gap-2">Dibuat dengan <x-landing.sticker name="heart" class="size-5 animate-wiggle" /> oleh Kelompok 4804_B-A</p>
    </div>
</footer>
