@props(['breadcrumbs' => []])

@php($user = auth()->user())

<header class="sticky top-0 z-10 px-4 pt-4 sm:px-6 lg:px-0 lg:pt-0">
    <div class="glass flex h-16 items-center justify-between gap-4 rounded-full pr-2 pl-3 shadow-glow sm:pl-6">
        <div class="flex min-w-0 items-center gap-3">
            <a href="{{ route($user->role->homeRoute()) }}" class="shrink-0 lg:hidden" aria-label="{{ config('app.name') }} dashboard">
                <x-landing.logo :with-text="false" />
            </a>

            <nav aria-label="Breadcrumb" class="min-w-0">
                <ol class="flex items-center gap-3 text-sm text-slate-500">
                    @foreach ($breadcrumbs as $crumb)
                        <li @class(['flex items-center gap-3', 'font-semibold text-ink' => $loop->last])>
                            @unless ($loop->first)
                                <x-icon name="chevron-right" class="size-4 text-slate-400" />
                            @endunless
                            <span class="truncate" @if ($loop->last) aria-current="page" @endif>{{ $crumb }}</span>
                        </li>
                    @endforeach
                </ol>
            </nav>
        </div>

        <div class="flex items-center gap-4">
            <button type="button" class="rounded-full p-2 text-slate-500 hover:bg-blue-50 hover:text-blue-600" aria-label="Notifikasi">
                <x-icon name="bell" />
            </button>

            <div class="hidden h-8 w-px bg-blue-100 sm:block"></div>

            <div class="flex items-center gap-3">
                <span class="flex size-10 items-center justify-center rounded-full bg-linear-to-br from-blue-400 to-indigo-500 text-sm font-semibold text-white shadow-glow">{{ $user->initials }}</span>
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
