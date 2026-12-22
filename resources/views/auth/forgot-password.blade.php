<x-layouts.guest title="Lupa kata sandi">
    <x-auth-panel title="Lupa kata sandi?" subtitle="Tenang, kami akan membantumu mendapatkan kembali akses ke akunmu." seed="11" />

    <section class="flex flex-col justify-center px-6 py-12 sm:px-16">
        <div class="mx-auto w-full max-w-md">
            <h2 class="text-2xl font-semibold tracking-tight">Atur ulang kata sandi</h2>
            <p class="mt-3 text-sm text-slate-500">Masukkan email akunmu dan kami akan mengirimkan tautan untuk membuat kata sandi baru.</p>

            <x-auth-status :status="session('status')" class="mt-6" />

            <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5" novalidate>
                @csrf

                <x-form.field name="email" type="email" label="Email" placeholder="nama@email.com" autocomplete="username" required autofocus />

                <x-button class="w-full">Kirim tautan</x-button>
            </form>

            <p class="mt-8 text-center text-sm text-slate-600">
                Ingat kata sandimu?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">Kembali masuk</a>
            </p>
        </div>
    </section>
</x-layouts.guest>
