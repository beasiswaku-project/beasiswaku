<x-layouts.base title="Akses Beasiswa Adil" class="overflow-x-hidden bg-cream text-ink">
    <x-landing.navbar />

    <main>
        <x-landing.hero />
        <x-landing.marquee :kategori="$daftarKategori" />
        <x-landing.fitur />
    </main>
</x-layouts.base>
