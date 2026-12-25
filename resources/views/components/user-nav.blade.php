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
    <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-2 sm:px-6" aria-label="Navigasi utama">
        <a href="{{ route('beranda') }}" class="flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">KlikKerja</a>
        <div class="flex flex-wrap items-center gap-x-1 text-sm font-medium">
            @foreach ($menu as [$label, $route])
                <a href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif
                   class="flex min-h-11 items-center rounded-control px-3 transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand {{ request()->routeIs($route) ? 'bg-brand-soft text-brand-strong' : 'text-muted' }}">
                    {{ $label }}
                    @if ($route === 'notifications.index' && $belumDibaca > 0)
                        <span class="ml-1 rounded-full bg-danger px-2 text-sm text-surface">{{ $belumDibaca }}<span class="sr-only"> belum dibaca</span></span>
                    @endif
                </a>
            @endforeach

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex min-h-11 items-center rounded-control px-3 transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand text-muted">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="flex min-h-11 items-center rounded-control bg-brand px-4 text-surface transition-colors hover:bg-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Masuk</a>
            @endauth
        </div>
    </nav>
</header>
