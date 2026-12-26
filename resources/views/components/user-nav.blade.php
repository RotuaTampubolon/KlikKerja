{{-- Menu utama semua halaman pengguna. Isinya mengikuti status login dan peran. --}}
@php
    $user = auth()->user();
    $punyaPeran = $user?->role !== null;
    $utama = [['Lowongan', 'job-postings.public.index']];

    if ($user?->role === \App\Enums\Role::Seeker) {
        $utama[] = ['Lamaran Saya', 'applications.index'];
    } elseif ($user?->role === \App\Enums\Role::Employer) {
        $utama[] = ['Lowongan Saya', 'job-postings.index'];
    }

    if ($punyaPeran && $user->verification_status !== \App\Enums\VerificationStatus::Verified) {
        $utama[] = ['Verifikasi', 'verifikasi.show'];
    }

    if (! $punyaPeran) {
        $utama[] = ['Cara Kerja', 'cara-kerja'];
    }

    $utama[] = ['Bantuan', 'help.index'];
    $akun = $punyaPeran ? [['Profil', 'profile.show', 'user'], ['Pengaturan', 'settings.show', 'settings']] : [];
    $belumDibaca = $punyaPeran ? $user->notifications()->whereNull('read_at')->count() : 0;
    $fokus = 'focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand';
@endphp
<header class="sticky top-0 z-40 border-b border-line bg-surface">
    <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-2 px-4 sm:px-6" aria-label="Navigasi utama">
        <a href="{{ route('beranda') }}" class="mr-auto flex min-h-16 items-center rounded-control lg:mr-6 {{ $fokus }}"><x-logo /></a>

        <div class="mr-auto hidden items-stretch gap-1 text-[0.9375rem] font-semibold lg:flex">
            @foreach ($utama as [$label, $route])
                <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif class="-mb-px flex min-h-16 items-center border-b-2 px-3 hover:text-ink {{ $fokus }} {{ request()->routeIs($route) ? 'border-brand text-ink' : 'border-transparent text-muted' }}">{{ $label }}</a>
            @endforeach
        </div>

        @if ($punyaPeran)
            <a href="{{ route('notifications.index') }}" @if (request()->routeIs('notifications.index')) aria-current="page" @endif class="relative grid size-11 place-items-center rounded-full hover:bg-paper {{ $fokus }}">
                <x-icon name="bell" class="size-6" />
                <span class="sr-only">Notifikasi</span>
                @if ($belumDibaca > 0)
                    <span class="absolute right-0 top-0 min-w-5 rounded-full bg-danger px-1 text-center text-xs font-bold leading-5 text-surface">{{ $belumDibaca }}<span class="sr-only"> belum dibaca</span></span>
                @endif
            </a>
        @endif

        @auth
            <details data-account class="relative hidden lg:block">
                <summary class="flex min-h-11 cursor-pointer items-center gap-2 rounded-full py-1 pl-1 pr-3 text-[0.9375rem] font-semibold hover:bg-paper {{ $fokus }}">
                    <x-avatar :user="$user" class="!size-9 !text-base" />{{ str($user->name)->before(' ') }}<x-icon name="right" class="size-4 rotate-90 text-muted" />
                </summary>
                <div class="absolute right-0 top-full mt-2 w-56 rounded-card bg-surface p-2 text-base font-semibold shadow-lift">
                    @foreach ($akun as [$label, $route, $ikon])
                        <a href="{{ route($route) }}" class="flex min-h-11 items-center gap-3 rounded-control px-3 hover:bg-paper {{ $fokus }}"><x-icon :name="$ikon" class="text-muted" />{{ $label }}</a>
                    @endforeach
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-control px-3 hover:bg-paper {{ $fokus }}"><x-icon name="logout" class="text-muted" />Keluar</button>
                    </form>
                </div>
            </details>
        @else
            <a href="{{ route('login') }}" class="hidden min-h-11 items-center rounded-full px-4 text-[0.9375rem] font-semibold hover:bg-paper sm:flex {{ $fokus }}">Masuk</a>
            <x-ui.button href="{{ route('register') }}" class="!text-[0.9375rem] max-sm:hidden">Daftar</x-ui.button>
        @endauth

        <button type="button" data-menu-toggle aria-expanded="false" aria-controls="menu-utama" class="flex min-h-11 items-center gap-2 rounded-full px-3 text-base font-semibold hover:bg-paper lg:hidden {{ $fokus }}">
            <x-icon name="menu" />Menu
        </button>

        <div id="menu-utama" data-menu class="hidden w-full border-t border-line py-2 text-lg font-semibold lg:hidden">
            @foreach ([...$utama, ...$akun] as $butir)
                <a href="{{ route($butir[1]) }}" @if (request()->routeIs($butir[1])) aria-current="page" @endif class="flex min-h-12 items-center rounded-control px-3 hover:bg-paper {{ $fokus }} {{ request()->routeIs($butir[1]) ? 'bg-brand-soft text-brand-strong' : '' }}">{{ $butir[0] }}</a>
            @endforeach
            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-12 w-full items-center rounded-control px-3 hover:bg-paper {{ $fokus }}">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex min-h-12 items-center rounded-control px-3 hover:bg-paper {{ $fokus }}">Masuk</a>
                <a href="{{ route('register') }}" class="flex min-h-12 items-center rounded-control px-3 hover:bg-paper {{ $fokus }}">Daftar</a>
            @endauth
        </div>
    </nav>
</header>
