@php
    $langkah = [
        ['icon' => 'user', 'judul' => 'Buat akun', 'teks' => 'Daftar gratis pakai email kampus atau pribadi, cuma butuh semenit.'],
        ['icon' => 'file-text', 'judul' => 'Lengkapi profil', 'teks' => 'Isi data diri, kondisi ekonomi keluarga, IPK, dan prestasimu.'],
        ['icon' => 'search', 'judul' => 'Temukan & daftar', 'teks' => 'Pilih beasiswa yang cocok, unggah dokumen, dan tulis esai motivasi.'],
        ['icon' => 'bell', 'judul' => 'Pantau hasilnya', 'teks' => 'Lihat status, jadwal wawancara, dan rincian nilaimu secara langsung.'],
    ];
@endphp

<section id="cara-kerja" class="scroll-mt-16 border-y border-blue-100 bg-blue-50 px-4 py-20 sm:px-6">
    <div class="mx-auto max-w-6xl">
        <div class="mx-auto max-w-2xl text-center" data-reveal>
            <p class="text-sm font-semibold text-blue-600">Cara kerja</p>
            <h2 class="mt-2 text-3xl tracking-tight text-ink sm:text-4xl">Empat langkah menuju <span class="text-blue-600">kampus impian</span></h2>
        </div>

        <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($langkah as $item)
                <li class="card rounded-2xl p-6" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms">
                    <div class="flex items-center justify-between">
                        <span class="grid size-11 place-items-center rounded-xl bg-blue-100 text-blue-700">
                            <x-icon :name="$item['icon']" class="size-5" />
                        </span>
                        <span class="font-display text-2xl font-bold text-blue-300" aria-hidden="true">{{ $loop->iteration }}</span>
                    </div>
                    <h3 class="mt-5 text-lg text-ink">{{ $item['judul'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">{{ $item['teks'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
