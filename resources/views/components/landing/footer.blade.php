<footer class="border-t border-blue-100 bg-white px-4 pt-12 pb-8 sm:px-6">
    <div class="mx-auto flex max-w-6xl flex-col gap-10 md:flex-row md:items-start md:justify-between">
        <div class="max-w-sm">
            <x-landing.logo />
            <p class="mt-4 text-slate-600">Akses beasiswa yang adil untuk mahasiswa dari keluarga kurang mampu. Dibuat untuk mendukung SDG 10.</p>
        </div>

        <nav class="grid grid-cols-2 gap-x-14 gap-y-3 font-medium text-slate-600" aria-label="Tautan footer">
            <a href="#fitur" class="transition hover:text-blue-700">Fitur</a>
            <a href="#program" class="transition hover:text-blue-700">Beasiswa</a>
            <a href="#cara-kerja" class="transition hover:text-blue-700">Cara Kerja</a>
            <a href="#faq" class="transition hover:text-blue-700">FAQ</a>
            @auth
                <a href="{{ route(auth()->user()->role->homeRoute()) }}" class="transition hover:text-blue-700">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="transition hover:text-blue-700">Masuk</a>
                <a href="{{ route('register') }}" class="transition hover:text-blue-700">Daftar</a>
            @endauth
        </nav>
    </div>

    <div class="mx-auto mt-10 flex max-w-6xl flex-col items-center justify-between gap-3 border-t border-blue-100 pt-6 text-sm text-slate-500 sm:flex-row">
        <p>&copy; {{ now()->year }} Tim {{ config('app.name') }}</p>
        <p class="flex items-center gap-2">Dibuat dengan <x-landing.sticker name="heart" class="size-4" /> oleh Kelompok 4804_B-A</p>
    </div>
</footer>
