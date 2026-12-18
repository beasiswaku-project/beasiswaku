@props(['breadcrumbs' => []])

@php($user = auth()->user())

<header class="sticky top-0 z-10 border-b border-blue-100 bg-white/90 backdrop-blur">
    <div class="mx-auto flex h-16 w-full max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
        <div class="flex min-w-0 items-center gap-3">
            <a href="{{ route($user->role->homeRoute()) }}" class="shrink-0 lg:hidden" aria-label="{{ config('app.name') }} dashboard">
                <x-landing.logo :with-text="false" />
            </a>

            <nav aria-label="Breadcrumb" class="min-w-0">
                <ol class="flex items-center gap-3 text-sm text-slate-500">
                    @foreach ($breadcrumbs as $crumb)
                        <li @class(['items-center gap-3', 'hidden shrink-0 sm:flex' => ! $loop->last, 'flex min-w-0 font-semibold text-ink' => $loop->last])>
                            @unless ($loop->first)
                                <x-icon name="chevron-right" class="hidden size-4 text-slate-400 sm:block" />
                            @endunless
                            <span class="truncate" @if ($loop->last) aria-current="page" @endif>{{ $crumb }}</span>
                        </li>
                    @endforeach
                </ol>
            </nav>
        </div>

        <div class="flex shrink-0 items-center gap-2 sm:gap-4">
            <button type="button" class="rounded-full p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600" aria-label="Notifikasi">
                <x-icon name="bell" />
            </button>

            <div class="hidden h-8 w-px bg-blue-100 sm:block lg:hidden"></div>

            {{-- On large screens the sidebar already shows who is signed in. --}}
            <div class="flex items-center gap-3 lg:hidden">
                <span class="flex size-10 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-700">{{ $user->initials }}</span>
                <div class="hidden sm:block">
                    <p class="text-sm font-semibold text-ink">{{ $user->nama }}</p>
                    <p class="text-xs text-slate-500">{{ $user->role->label() }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                @csrf
                <button type="submit" class="rounded-full p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600" aria-label="Keluar">
                    <x-icon name="log-out" />
                </button>
            </form>
        </div>
    </div>
</header>
