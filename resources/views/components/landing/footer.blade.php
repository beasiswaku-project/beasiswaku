<footer class="rounded-t-[3rem] border-t-[3px] border-ink bg-ink px-4 pt-14 pb-8 text-white">
    <div class="mx-auto flex max-w-6xl flex-col gap-10 md:flex-row md:items-start md:justify-between">
        <div class="max-w-sm">
            <span class="inline-block rounded-full bg-white px-3 py-1.5">
                <x-landing.logo />
            </span>
            <p class="mt-5 font-medium text-white/70">Akses beasiswa yang adil untuk mahasiswa dari keluarga kurang mampu. Dibuat untuk mendukung SDG 10.</p>
        </div>

        <nav class="grid grid-cols-2 gap-x-14 gap-y-3 font-bold" aria-label="Tautan footer">
            <a href="#fitur" class="transition hover:text-sunny">Fitur</a>
            <a href="#program" class="transition hover:text-sunny">Beasiswa</a>
            <a href="#cara-kerja" class="transition hover:text-sunny">Cara Kerja</a>
            <a href="#faq" class="transition hover:text-sunny">FAQ</a>
            @auth
                <a href="{{ route(auth()->user()->role->homeRoute()) }}" class="transition hover:text-sunny">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="transition hover:text-sunny">Masuk</a>
                <a href="{{ route('register') }}" class="transition hover:text-sunny">Daftar</a>
            @endauth
        </nav>
    </div>

    <div class="mx-auto mt-12 flex max-w-6xl flex-col items-center justify-between gap-3 border-t-2 border-dashed border-white/20 pt-6 text-sm font-semibold text-white/60 sm:flex-row">
        <p>&copy; {{ now()->year }} Tim {{ config('app.name') }}</p>
        <p class="flex items-center gap-2">Dibuat dengan <x-landing.sticker name="heart" class="size-5 animate-wiggle" /> oleh Kelompok 4804_B-A</p>
    </div>
</footer>
