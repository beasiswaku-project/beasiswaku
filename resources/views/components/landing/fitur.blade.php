@php
    $fitur = [
        ['icon' => 'sparkles', 'warna' => 'bg-sky', 'putar' => '-rotate-2', 'judul' => 'Pencocokan Pintar', 'teks' => 'Lihat persentase kecocokan profilmu dengan syarat setiap beasiswa, tanpa baca brosur satu per satu.'],
        ['icon' => 'search', 'warna' => 'bg-sunny', 'putar' => 'rotate-2', 'judul' => 'Skor Ekonomi Transparan', 'teks' => 'Skor kebutuhan dihitung dari penghasilan per anggota keluarga, KIP-K/DTSEN, dan prioritas wilayah 3T.'],
        ['icon' => 'clipboard-check', 'warna' => 'bg-mint', 'putar' => '-rotate-1', 'judul' => 'Seleksi Bisa Ditelusuri', 'teks' => 'Rincian nilai per komponen bisa kamu lihat sendiri, jadi alasan lolos atau tidak lolos selalu jelas.'],
        ['icon' => 'graduation-cap', 'warna' => 'bg-bubblegum', 'putar' => 'rotate-1', 'judul' => 'Didampingi sampai Lulus', 'teks' => 'Setelah diterima, pantau pencairan dana dan kirim laporan studi dari satu tempat.'],
    ];
@endphp

<section id="fitur" class="scroll-mt-28 px-4 py-24">
    <div class="mx-auto max-w-6xl">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="inline-block -rotate-2 rounded-full border-[3px] border-ink bg-mint px-4 py-1 text-sm font-extrabold text-ink">Kenapa BeasiswaKu?</p>
            <h2 class="mt-5 text-4xl font-black tracking-tight text-ink sm:text-5xl">Cari beasiswa jadi <span class="text-grape">seru</span>, bukan ribet</h2>
            <p class="mt-4 text-lg font-medium text-ink/70">Semua yang kamu butuhkan untuk menemukan, mendaftar, dan menjalani beasiswa ada di sini.</p>
        </div>

        <div class="mt-16 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($fitur as $item)
                <article class="group rounded-[2rem] border-[3px] border-ink bg-white p-6 shadow-sticker transition duration-300 hover:-translate-y-2 hover:rotate-0 {{ $item['putar'] }}" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                    <span class="grid size-16 place-items-center rounded-2xl border-[3px] border-ink {{ $item['warna'] }} transition duration-300 group-hover:scale-110 group-hover:-rotate-12">
                        <x-icon :name="$item['icon']" class="size-8 text-ink" />
                    </span>
                    <h3 class="mt-6 text-xl font-black text-ink">{{ $item['judul'] }}</h3>
                    <p class="mt-3 font-medium text-ink/70">{{ $item['teks'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
