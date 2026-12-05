<x-layouts.base title="Akses Beasiswa Adil" class="bg-cream">
    <main>
        <h1>{{ config('app.name') }}</h1>
        <p>Akses beasiswa yang adil untuk mahasiswa dari keluarga kurang mampu.</p>
        <a href="{{ route('register') }}">Daftar gratis</a>
        <a href="{{ route('login') }}">Masuk</a>
    </main>
</x-layouts.base>
