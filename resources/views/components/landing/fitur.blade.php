@php
    $fitur = [
        ['icon' => 'sparkles', 'gradien' => 'from-sky-400 to-blue-500', 'cahaya' => 'from-sky-100', 'judul' => 'Pencocokan Pintar', 'teks' => 'Lihat persentase kecocokan profilmu dengan syarat setiap beasiswa, tanpa baca brosur satu per satu.'],
        ['icon' => 'search', 'gradien' => 'from-blue-400 to-indigo-500', 'cahaya' => 'from-blue-100', 'judul' => 'Skor Ekonomi Transparan', 'teks' => 'Skor kebutuhan dihitung dari penghasilan per anggota keluarga, KIP-K/DTSEN, dan prioritas wilayah 3T.'],
        ['icon' => 'clipboard-check', 'gradien' => 'from-indigo-400 to-violet-500', 'cahaya' => 'from-indigo-100', 'judul' => 'Seleksi Bisa Ditelusuri', 'teks' => 'Rincian nilai per komponen bisa kamu lihat sendiri, jadi alasan lolos atau tidak lolos selalu jelas.'],
        ['icon' => 'graduation-cap', 'gradien' => 'from-cyan-400 to-sky-500', 'cahaya' => 'from-cyan-100', 'judul' => 'Didampingi sampai Lulus', 'teks' => 'Setelah diterima, pantau pencairan dana dan kirim laporan studi dari satu tempat.'],
    ];
@endphp

<section id="fitur" class="scroll-mt-28 px-4 py-24">
    <div class="mx-auto max-w-6xl">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="inline-block rounded-full bg-blue-100/80 px-4 py-1 text-sm font-semibold text-blue-700">Kenapa BeasiswaKu?</p>
            <h2 class="mt-5 text-4xl tracking-tight text-ink sm:text-5xl">Cari beasiswa jadi <span class="text-gradient">seru</span>, bukan ribet</h2>
            <p class="mt-4 text-lg text-slate-600">Semua yang kamu butuhkan untuk menemukan, mendaftar, dan menjalani beasiswa ada di sini.</p>
        </div>

        <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($fitur as $item)
                <article class="card-3d group relative rounded-[2rem] p-6" data-tilt data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                    <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-[2rem]" aria-hidden="true"><div class="absolute -top-16 -right-16 size-40 rounded-full bg-linear-to-br to-transparent opacity-80 transition duration-500 group-hover:scale-150 {{ $item['cahaya'] }}"></div></div>
                    <span class="relative grid size-14 place-items-center rounded-2xl bg-linear-to-br text-white shadow-glow transition duration-300 group-hover:-rotate-12 {{ $item['gradien'] }}" data-depth style="--depth: 46">
                        <x-icon :name="$item['icon']" class="size-7" />
                    </span>
                    <h3 class="relative mt-6 text-xl text-ink" data-depth style="--depth: 28">{{ $item['judul'] }}</h3>
                    <p class="relative mt-3 text-slate-600" data-depth style="--depth: 14">{{ $item['teks'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
