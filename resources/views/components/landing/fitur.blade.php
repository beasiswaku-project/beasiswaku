@php
    $fitur = [
        ['icon' => 'sparkles', 'judul' => 'Pencocokan Pintar', 'teks' => 'Lihat persentase kecocokan profilmu dengan syarat setiap beasiswa, tanpa baca brosur satu per satu.'],
        ['icon' => 'search', 'judul' => 'Skor Ekonomi Transparan', 'teks' => 'Skor kebutuhan dihitung dari penghasilan per anggota keluarga, KIP-K/DTSEN, dan prioritas wilayah 3T.'],
        ['icon' => 'clipboard-check', 'judul' => 'Seleksi Bisa Ditelusuri', 'teks' => 'Rincian nilai per komponen bisa kamu lihat sendiri, jadi alasan lolos atau tidak lolos selalu jelas.'],
        ['icon' => 'graduation-cap', 'judul' => 'Didampingi sampai Lulus', 'teks' => 'Setelah diterima, pantau pencairan dana dan kirim laporan studi dari satu tempat.'],
    ];
@endphp

<section id="fitur" class="scroll-mt-16 px-4 py-20 sm:px-6">
    <div class="mx-auto max-w-6xl">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-semibold text-blue-600">Kenapa BeasiswaKu?</p>
            <h2 class="mt-2 text-3xl tracking-tight text-ink sm:text-4xl">Cari beasiswa jadi <span class="text-blue-600">seru</span>, bukan ribet</h2>
            <p class="mt-4 text-lg text-slate-600">Semua yang kamu butuhkan untuk menemukan, mendaftar, dan menjalani beasiswa ada di sini.</p>
        </div>

        <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($fitur as $item)
                <article class="card rounded-2xl p-6" data-reveal style="--reveal-delay: {{ $loop->index * 120 }}ms">
                    <span class="grid size-11 place-items-center rounded-xl bg-blue-100 text-blue-700">
                        <x-icon :name="$item['icon']" class="size-5" />
                    </span>
                    <h3 class="mt-5 text-lg text-ink">{{ $item['judul'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['teks'] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>
