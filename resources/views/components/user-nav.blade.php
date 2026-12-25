{{-- Menu utama semua halaman pengguna. Isinya mengikuti status login dan peran. --}}
@php
    $user = auth()->user();
    $menu = [['Lowongan', 'job-postings.public.index']];

    if ($user?->role === \App\Enums\Role::Seeker) {
        $menu[] = ['Lamaran Saya', 'applications.index'];
    } elseif ($user?->role === \App\Enums\Role::Employer) {
        $menu[] = ['Lowongan Saya', 'job-postings.index'];
    }

    if ($user?->role !== null) {
        if ($user->verification_status !== \App\Enums\VerificationStatus::Verified) {
            $menu[] = ['Verifikasi', 'verifikasi.show'];
        }
        $menu[] = ['Notifikasi', 'notifications.index'];
        $menu[] = ['Profil', 'profile.show'];
        $menu[] = ['Pengaturan', 'settings.show'];
    } else {
        $menu[] = ['Cara Kerja', 'cara-kerja'];
    }

    $menu[] = ['Bantuan', 'help.index'];
    $belumDibaca = $user?->role !== null ? $user->notifications()->whereNull('read_at')->count() : 0;
@endphp
<header class="border-b border-line bg-surface">
    <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-4 px-4 py-2 sm:px-6" aria-label="Navigasi utama">
        <a href="{{ route('beranda') }}" class="flex min-h-11 items-center rounded-control focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-logo /></a>

        <button type="button" data-menu-toggle aria-expanded="false" aria-controls="menu-utama" class="flex min-h-11 items-center gap-2 rounded-control px-3 text-base font-semibold hover:bg-paper lg:hidden focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
            <x-icon name="menu" />Menu
            @if ($belumDibaca > 0)
                <span class="size-2.5 rounded-full bg-danger"><span class="sr-only">Ada notifikasi baru</span></span>
            @endif
        </button>

        <div id="menu-utama" data-menu class="hidden w-full flex-col gap-1 pb-2 text-base font-semibold lg:flex lg:w-auto lg:flex-row lg:items-center lg:pb-0 lg:text-sm">
            @foreach ($menu as [$label, $route])
                <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                   class="flex min-h-11 items-center rounded-control px-3 hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand {{ request()->routeIs($route) ? 'bg-brand-soft text-brand-strong' : 'text-muted' }}">
                    {{ $label }}
                    @if ($route === 'notifications.index' && $belumDibaca > 0)
                        <span class="ml-1.5 rounded-full bg-danger px-2 text-sm text-surface">{{ $belumDibaca }}<span class="sr-only"> belum dibaca</span></span>
                    @endif
                </a>
            @endforeach

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-11 w-full items-center rounded-control px-3 text-muted hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex min-h-11 items-center justify-center rounded-control bg-brand px-4 text-surface hover:bg-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Masuk</a>
            @endauth
        </div>
    </nav>
</header>
