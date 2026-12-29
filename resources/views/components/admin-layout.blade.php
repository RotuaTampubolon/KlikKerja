@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Admin KlikKerja</title>
    <x-head-assets />
</head>
<body class="admin min-h-screen bg-paper font-sans text-ink antialiased lg:grid lg:grid-cols-[15rem_minmax(0,1fr)]">
    @php
        $jumlah = \App\Services\AdminTaskQueue::openCounts();
        // [ikon, teks, nama route, pola route yang dianggap aktif, jumlah pekerjaan menunggu]
        $menu = [
            '' => [
                ['lainnya', 'Dashboard', 'admin.dashboard', 'admin.dashboard', 0],
            ],
            'Perlu dicek' => [
                ['shield', 'Verifikasi', 'admin.verifikasi.index', 'admin.verifikasi.*', $jumlah['verification'] ?? 0],
                ['flag', 'Laporan', 'admin.reports.index', 'admin.reports.*', $jumlah['report'] ?? 0],
                ['ticket', 'Tiket', 'admin.tickets.index', 'admin.tickets.*', $jumlah['ticket'] ?? 0],
            ],
            'Kelola' => [
                ['users', 'Pengguna', 'admin.users.index', 'admin.users.*', $jumlah['deletion'] ?? 0],
                ['briefcase', 'Lowongan', 'admin.job-postings.index', 'admin.job-postings.*', 0],
                ['file', 'Konten', 'admin.contents.index', 'admin.contents.*', 0],
                ['clock', 'Moderasi', 'admin.moderations.index', 'admin.moderations.*', 0],
            ],
        ];
        $totalMenunggu = array_sum($jumlah);
    @endphp
    <header class="bg-brand-strong text-surface lg:sticky lg:top-0 lg:flex lg:h-screen lg:flex-col">
        <div class="flex items-center justify-between gap-2 px-4 pt-3 lg:px-5 lg:py-5">
            <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-control focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-surface"><x-logo /><span class="sr-only">Admin</span></a>
            <div class="flex items-center">
                <a href="{{ route('admin.dashboard') }}#perlu-ditangani" class="relative grid size-11 place-items-center rounded-full hover:bg-brand focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-surface">
                    <x-icon name="bell" class="size-6" />
                    <span class="sr-only">{{ $totalMenunggu }} pekerjaan perlu ditangani</span>
                    @if ($totalMenunggu > 0)
                        <span aria-hidden="true" class="absolute right-0 top-0 min-w-5 rounded-full bg-wage px-1 text-center text-xs font-bold leading-5 text-ink">{{ $totalMenunggu }}</span>
                    @endif
                </a>
                <form method="POST" action="{{ route('admin.logout') }}" class="lg:hidden">
                    @csrf
                    <button type="submit" class="min-h-11 rounded-control px-3 text-base font-semibold hover:bg-brand focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-surface">Keluar</button>
                </form>
            </div>
        </div>
        {{-- relative: teks sr-only di dalamnya ikut tergulung, tidak melebarkan halaman di HP. --}}
        <nav data-admin-menu class="relative flex gap-1 overflow-x-auto px-3 pb-3 text-base font-semibold [scrollbar-width:none] lg:flex-1 lg:flex-col lg:overflow-y-auto" aria-label="Navigasi admin">
            @foreach ($menu as $kelompok => $isi)
                <div class="flex shrink-0 gap-1 lg:flex-col {{ $kelompok !== '' ? 'lg:mt-4' : '' }}" @if ($kelompok !== '') role="group" aria-label="{{ $kelompok }}" @endif>
                    @if ($kelompok !== '')
                        <p aria-hidden="true" class="px-3 pb-1 text-sm font-semibold text-surface/75 max-lg:hidden">{{ $kelompok }}</p>
                    @endif
                    @foreach ($isi as [$ikon, $teks, $route, $pola, $menunggu])
                        <a href="{{ route($route) }}" @if (request()->routeIs($pola)) aria-current="page" @endif class="flex min-h-11 shrink-0 items-center gap-3 rounded-control px-3 focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-surface {{ request()->routeIs($pola) ? 'bg-surface text-ink' : 'hover:bg-brand' }}">
                            <x-icon :name="$ikon" class="max-lg:hidden" />{{ $teks }}
                            @if ($menunggu > 0)
                                <span class="rounded-full bg-wage px-2 text-xs font-bold leading-5 text-ink lg:ml-auto">{{ $menunggu }}<span class="sr-only"> menunggu</span></span>
                            @endif
                        </a>
                    @endforeach
                </div>
            @endforeach
        </nav>
        <form method="POST" action="{{ route('admin.logout') }}" class="hidden border-t border-surface/20 p-3 lg:block">
            @csrf
            <button type="submit" class="flex min-h-11 w-full items-center gap-3 rounded-control px-3 text-base font-semibold hover:bg-brand focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-surface"><x-icon name="logout" />Keluar</button>
        </form>
    </header>

    <main class="mx-auto w-full max-w-6xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        @if (isset($errors) && $errors->any())
            <x-ui.alert variant="danger">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        {{ $slot }}
    </main>
</body>
</html>