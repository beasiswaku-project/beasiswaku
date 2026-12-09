<x-layouts.app title="Dashboard" :breadcrumbs="['Mahasiswa', 'Dashboard']">
    <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Halo, {{ auth()->user()->nama }}</h1>
    <p class="mt-2 text-slate-500">Lengkapi profilmu untuk mendapatkan rekomendasi beasiswa yang sesuai.</p>
</x-layouts.app>
