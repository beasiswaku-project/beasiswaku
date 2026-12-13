<x-layouts.guest title="Buat akun">
    <section class="px-6 py-12 sm:px-12">
        <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Buat akun mahasiswa</h1>
        <p class="mt-2 text-slate-500">Mulai langkahmu mendapatkan dukungan pendidikan</p>

        <form method="POST" action="{{ route('register') }}" class="mt-8" novalidate>
            @csrf

            <div class="grid gap-x-6 gap-y-5 sm:grid-cols-2">
                <x-form.field name="nama" label="Nama lengkap" autocomplete="name" required autofocus />
                <x-form.field name="nik" label="NIK" inputmode="numeric" maxlength="16" required />
                <x-form.field name="email" type="email" label="Email" autocomplete="email" required />
                <x-form.field name="no_telepon" type="tel" label="Nomor telepon" placeholder="08xxxxxxxxxx" autocomplete="tel" required />
                <x-form.field name="password" type="password" label="Password" autocomplete="new-password" required />
                <x-form.field name="password_confirmation" type="password" label="Konfirmasi password" autocomplete="new-password" required />
            </div>

            <div class="mt-6">
                <label class="inline-flex items-center gap-2.5 text-sm text-slate-600">
                    <input type="checkbox" name="terms" value="1" @checked(old('terms')) class="size-4 rounded border-slate-300 text-blue-500 focus:ring-blue-500">
                    Saya menyetujui syarat dan kebijakan privasi
                </label>

                @error('terms')
                    <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <x-button class="mt-8 w-full">Buat akun</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-600">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-blue-500 hover:text-blue-600">Masuk</a>
        </p>
    </section>

    <x-auth-panel title="Satu akun untuk semua kebutuhanmu" seed="5" :with-logo="false" class="justify-start!">
        <ul class="mt-10 space-y-4">
            @foreach ([
                'user' => 'Lengkapi profil',
                'search' => 'Temukan beasiswa',
                'clipboard-check' => 'Pantau proses seleksi',
            ] as $icon => $feature)
                <li class="card-3d flex items-center gap-4 rounded-2xl p-2 pr-5 font-medium" data-tilt data-tilt-max="10">
                    <span class="flex size-12 items-center justify-center rounded-xl bg-linear-to-br from-blue-400 to-indigo-500 text-white shadow-glow" data-depth style="--depth: 26">
                        <x-icon :name="$icon" />
                    </span>
                    <span data-depth style="--depth: 12">{{ $feature }}</span>
                </li>
            @endforeach
        </ul>
    </x-auth-panel>
</x-layouts.guest>
