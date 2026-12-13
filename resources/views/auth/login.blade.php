<x-layouts.guest title="Masuk">
    <x-auth-panel title="Akses pendidikan yang lebih setara" subtitle="Temukan beasiswa yang sesuai dengan kebutuhan dan potensimu." seed="3">
        <ul class="mt-12 space-y-3 text-sm font-semibold text-ink">
            @foreach (['sparkles' => 'Rekomendasi personal', 'clipboard-check' => 'Verifikasi transparan', 'graduation-cap' => 'Dukungan sampai lulus'] as $icon => $poin)
                <li class="card-3d flex w-fit items-center gap-3 rounded-2xl py-2 pr-5 pl-2" data-tilt data-tilt-max="10">
                    <span class="grid size-9 place-items-center rounded-xl bg-linear-to-br from-blue-400 to-indigo-500 text-white" data-depth style="--depth: 24"><x-icon :name="$icon" class="size-5" /></span>
                    {{ $poin }}
                </li>
            @endforeach
        </ul>
    </x-auth-panel>

    <section class="flex flex-col justify-center px-6 py-12 sm:px-16">
        <div class="mx-auto w-full max-w-md">
            <h2 class="text-2xl font-semibold tracking-tight">Masuk ke {{ config('app.name') }}</h2>
            <p class="mt-3 text-sm text-slate-500">Gunakan akunmu untuk melanjutkan</p>

            <x-auth-status :status="session('status')" class="mt-6" />

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                <x-form.field name="email" type="email" label="Email" placeholder="nama@email.com" autocomplete="username" required autofocus />
                <x-form.field name="password" type="password" label="Kata sandi" placeholder="Masukkan kata sandi" autocomplete="current-password" required />

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2.5 text-sm text-slate-900">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-slate-300 text-blue-500 focus:ring-blue-500">
                        Ingat saya
                    </label>

                    <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-500 hover:text-blue-600">Lupa kata sandi?</a>
                </div>

                <x-button class="w-full">Masuk</x-button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-600">
                Belum punya akun?
                <a href="{{ route('register') }}" class="font-medium text-blue-500 hover:text-blue-600">Daftar sekarang</a>
            </p>

            <p class="mt-8 text-center text-xs text-slate-500">Mahasiswa atau administrator</p>
        </div>
    </section>
</x-layouts.guest>
