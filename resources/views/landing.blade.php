<x-layouts.base title="Akses Beasiswa Adil" class="overflow-x-hidden bg-cream text-ink">
    <x-landing.navbar />

    <main>
        <x-landing.hero />
        <x-landing.marquee :kategori="$daftarKategori" />
        <x-landing.fitur />
        <x-landing.statistik :statistik="$statistik" />
        <x-landing.program :program="$programUnggulan" />
        <x-landing.cara-kerja />
        <x-landing.misi />
    </main>
</x-layouts.base>
