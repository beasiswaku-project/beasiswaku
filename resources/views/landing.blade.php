<x-layouts.base title="Akses Beasiswa Adil" class="overflow-x-hidden bg-linear-to-b from-blue-50 via-white to-indigo-50/60 text-ink [&_:is(h1,h2,h3)]:font-display [&_:is(h1,h2,h3)]:font-bold [&_:is(h1,h2)]:text-balance">
    <x-landing.navbar />

    <main>
        <x-landing.hero />
        <x-landing.marquee :kategori="$daftarKategori" />
        <x-landing.fitur />
        <x-landing.statistik :statistik="$statistik" />
        <x-landing.program :program="$programUnggulan" />
        <x-landing.cara-kerja />
        <x-landing.misi />
        <x-landing.faq />
        <x-landing.cta />
    </main>

    <x-landing.footer />
</x-layouts.base>
