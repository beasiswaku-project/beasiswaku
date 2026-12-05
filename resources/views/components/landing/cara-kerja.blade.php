@php
    $langkah = [
        ['icon' => 'user', 'warna' => 'bg-sunny', 'judul' => 'Buat akun', 'teks' => 'Daftar gratis pakai email kampus atau pribadi, cuma butuh semenit.'],
        ['icon' => 'file-text', 'warna' => 'bg-sky', 'judul' => 'Lengkapi profil', 'teks' => 'Isi data diri, kondisi ekonomi keluarga, IPK, dan prestasimu.'],
        ['icon' => 'search', 'warna' => 'bg-mint', 'judul' => 'Temukan & daftar', 'teks' => 'Pilih beasiswa yang cocok, unggah dokumen, dan tulis esai motivasi.'],
        ['icon' => 'bell', 'warna' => 'bg-bubblegum', 'judul' => 'Pantau hasilnya', 'teks' => 'Lihat status, jadwal wawancara, dan rincian nilaimu secara langsung.'],
    ];
@endphp

<section id="cara-kerja" class="relative scroll-mt-28 overflow-hidden bg-sky/15 px-4 py-24">
    <x-landing.sticker name="plane" class="absolute top-12 left-[8%] hidden size-14 animate-float-slow lg:block" />
    <x-landing.sticker name="star" class="absolute right-[6%] bottom-16 hidden size-12 animate-wiggle lg:block" />

    <div class="mx-auto max-w-6xl">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="inline-block -rotate-2 rounded-full border-[3px] border-ink bg-white px-4 py-1 text-sm font-extrabold text-ink">Cara kerja</p>
            <h2 class="mt-5 text-4xl font-black tracking-tight text-ink sm:text-5xl">Empat langkah menuju <span class="text-grape">kampus impian</span></h2>
        </div>

        <ol class="relative mt-16 grid gap-10 md:grid-cols-4 md:gap-6">
            <svg class="absolute top-10 right-[12%] left-[12%] hidden h-6 md:block" viewBox="0 0 600 24" preserveAspectRatio="none" aria-hidden="true">
                <path d="M0 12c50-16 100 16 150 0s100-16 150 0 100 16 150 0 100-16 150 0" fill="none" stroke="var(--color-ink)" stroke-width="3" stroke-dasharray="10 10" />
            </svg>

            @foreach ($langkah as $item)
                <li class="relative flex flex-col items-center text-center" data-reveal style="--reveal-delay: {{ $loop->index * 150 }}ms">
                    <span class="relative grid size-20 place-items-center rounded-full border-[3px] border-ink shadow-sticker transition duration-300 hover:scale-110 hover:rotate-12 {{ $item['warna'] }}">
                        <x-icon :name="$item['icon']" class="size-9 text-ink" />
                        <span class="absolute -top-2 -right-2 grid size-8 place-items-center rounded-full border-[3px] border-ink bg-white text-sm font-black text-ink">{{ $loop->iteration }}</span>
                    </span>
                    <h3 class="mt-6 text-xl font-black text-ink">{{ $item['judul'] }}</h3>
                    <p class="mt-2 max-w-60 font-medium text-ink/70">{{ $item['teks'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
