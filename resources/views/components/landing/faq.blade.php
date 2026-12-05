@php
    $pertanyaan = [
        ['tanya' => 'Apakah BeasiswaKu gratis?', 'jawab' => 'Ya, gratis sepenuhnya untuk mahasiswa. Kamu cukup membuat akun dan melengkapi profil.'],
        ['tanya' => 'Siapa saja yang bisa mendaftar?', 'jawab' => 'Mahasiswa aktif jenjang D3, D4, S1, dan S2. Setiap program punya syarat sendiri, dan halaman pencocokan akan menunjukkan mana yang cocok untukmu.'],
        ['tanya' => 'Bagaimana skor kebutuhan ekonomi dihitung?', 'jawab' => 'Dari penghasilan orang tua per anggota keluarga, status KIP-K atau DTSEN desil 1–4 yang terbukti, dan skor prioritas wilayah. Rumusnya sama untuk semua pendaftar.'],
        ['tanya' => 'Dokumen apa yang perlu disiapkan?', 'jawab' => 'Tergantung program, misalnya KTM, transkrip, dan bukti kondisi ekonomi. Berkas diunggah dalam format PDF, JPG, atau PNG maksimal 2 MB.'],
        ['tanya' => 'Bisakah aku melihat kenapa aku lolos atau tidak?', 'jawab' => 'Bisa. Rincian nilai per komponen dapat kamu lihat di halaman hasil pendaftaran.'],
    ];
@endphp

<section id="faq" class="scroll-mt-28 px-4 py-24">
    <div class="mx-auto grid max-w-6xl gap-12 lg:grid-cols-[1fr_1.4fr]">
        <div class="text-center lg:text-left" data-reveal>
            <p class="inline-block rounded-full bg-blue-100/80 px-4 py-1 text-sm font-semibold text-blue-700">FAQ</p>
            <h2 class="mt-5 text-4xl tracking-tight text-ink sm:text-5xl">Masih <span class="text-gradient">penasaran?</span></h2>
            <p class="mt-4 text-lg text-slate-600">Uli sudah merangkum pertanyaan yang paling sering ditanyakan.</p>
            <x-landing.maskot class="mx-auto mt-8 hidden w-44 animate-float-slow lg:mx-0 lg:block" />
        </div>

        <div class="flex flex-col gap-4">
            @foreach ($pertanyaan as $item)
                <details class="glass group rounded-[1.75rem] shadow-glow transition open:bg-linear-to-br open:from-white open:to-blue-50" data-reveal style="--reveal-delay: {{ $loop->index * 80 }}ms" @if ($loop->first) open @endif>
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 px-6 py-5 text-lg font-semibold text-ink [&::-webkit-details-marker]:hidden">
                        {{ $item['tanya'] }}
                        <span class="grid size-9 shrink-0 place-items-center rounded-full bg-linear-to-br from-sky-400 to-blue-500 text-white shadow-glow transition duration-300 group-open:rotate-45 group-open:from-indigo-400 group-open:to-violet-500">
                            <x-icon name="plus" class="size-5" />
                        </span>
                    </summary>
                    <p class="px-6 pb-6 text-slate-600">{{ $item['jawab'] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>
