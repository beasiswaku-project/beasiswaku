@php
    $langkah = [
        ['icon' => 'user', 'gradien' => 'from-sky-400 to-blue-500', 'judul' => 'Buat akun', 'teks' => 'Daftar gratis pakai email kampus atau pribadi, cuma butuh semenit.'],
        ['icon' => 'file-text', 'gradien' => 'from-blue-400 to-indigo-500', 'judul' => 'Lengkapi profil', 'teks' => 'Isi data diri, kondisi ekonomi keluarga, IPK, dan prestasimu.'],
        ['icon' => 'search', 'gradien' => 'from-indigo-400 to-violet-500', 'judul' => 'Temukan & daftar', 'teks' => 'Pilih beasiswa yang cocok, unggah dokumen, dan tulis esai motivasi.'],
        ['icon' => 'bell', 'gradien' => 'from-cyan-400 to-sky-500', 'judul' => 'Pantau hasilnya', 'teks' => 'Lihat status, jadwal wawancara, dan rincian nilaimu secara langsung.'],
    ];
@endphp

<section id="cara-kerja" class="relative scroll-mt-28 overflow-hidden px-4 py-24">
    <div class="pointer-events-none absolute inset-0 bg-linear-to-b from-transparent via-blue-100/60 to-transparent" aria-hidden="true"></div>
    <x-landing.sticker name="plane" class="absolute top-12 left-[8%] hidden size-14 animate-float-slow lg:block" />
    <x-landing.sticker name="star" class="absolute right-[6%] bottom-16 hidden size-12 animate-wiggle lg:block" />

    <div class="relative mx-auto max-w-6xl">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="inline-block rounded-full bg-blue-100/80 px-4 py-1 text-sm font-semibold text-blue-700">Cara kerja</p>
            <h2 class="mt-5 text-4xl tracking-tight text-ink sm:text-5xl">Empat langkah menuju <span class="text-gradient">kampus impian</span></h2>
        </div>

        <ol class="relative mt-16 grid gap-10 md:grid-cols-4 md:gap-6">
            <svg class="absolute top-10 right-[12%] left-[12%] hidden h-6 md:block" viewBox="0 0 600 24" preserveAspectRatio="none" aria-hidden="true">
                <defs>
                    <linearGradient id="langkah-garis" x1="0" x2="1">
                        <stop offset="0" stop-color="#e3a457" />
                        <stop offset="0.5" stop-color="#bd5b3a" />
                        <stop offset="1" stop-color="#c2a77b" />
                    </linearGradient>
                </defs>
                <path d="M0 12c50-16 100 16 150 0s100-16 150 0 100 16 150 0 100-16 150 0" fill="none" stroke="url(#langkah-garis)" stroke-width="3" stroke-dasharray="10 10" stroke-linecap="round" />
            </svg>

            @foreach ($langkah as $item)
                <li class="relative flex flex-col items-center text-center" data-reveal style="--reveal-delay: {{ $loop->index * 150 }}ms">
                    <span class="relative grid size-20 place-items-center rounded-full bg-linear-to-br text-white ring-8 ring-white/70 shadow-[0_8px_0_var(--color-clay-700),0_18px_30px_-8px_rgb(161_74_45/0.5)] transition duration-300 hover:-translate-y-1 hover:rotate-12 {{ $item['gradien'] }}">
                        <x-icon :name="$item['icon']" class="size-9" />
                        <span class="absolute -top-2 -right-2 grid size-8 place-items-center rounded-full bg-white text-sm font-bold text-blue-600 shadow-md">{{ $loop->iteration }}</span>
                    </span>
                    <h3 class="mt-6 text-xl text-ink">{{ $item['judul'] }}</h3>
                    <p class="mt-2 max-w-60 text-slate-600">{{ $item['teks'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
