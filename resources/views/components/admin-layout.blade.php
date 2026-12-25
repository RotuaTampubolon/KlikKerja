@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Admin KlikKerja</title>
    <x-head-assets />
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    @php
        $jumlah = \App\Services\AdminTaskQueue::openCounts();
        // [teks, nama route, pola route yang dianggap aktif, jumlah pekerjaan menunggu]
        $menu = [
            ['Dashboard', 'admin.dashboard', 'admin.dashboard', 0],
            ['Verifikasi', 'admin.verifikasi.index', 'admin.verifikasi.*', $jumlah['verification'] ?? 0],
            ['Laporan', 'admin.reports.index', 'admin.reports.*', $jumlah['report'] ?? 0],
            ['Tiket', 'admin.tickets.index', 'admin.tickets.*', $jumlah['ticket'] ?? 0],
            ['Pengguna', 'admin.users.index', 'admin.users.*', 0],
            ['Lowongan', 'admin.job-postings.index', 'admin.job-postings.*', 0],
            ['Moderasi', 'admin.moderations.index', 'admin.moderations.*', 0],
            ['Konten', 'admin.contents.index', 'admin.contents.*', 0],
        ];
        $totalMenunggu = array_sum($jumlah);
    @endphp
    <header class="bg-brand-strong text-surface">
        <nav class="mx-auto max-w-6xl px-4 py-2 sm:px-6" aria-label="Navigasi admin">
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center gap-2 rounded-control focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface"><x-logo /><span class="font-semibold">Admin</span></a>
                <div class="flex items-center gap-1">
                    <a href="{{ route('admin.dashboard') }}#perlu-ditangani" class="relative grid size-11 place-items-center rounded-full hover:bg-brand focus-visible:outline-2 focus-visible:outline-surface">
                        <x-icon name="bell" class="size-6" />
                        <span class="sr-only">{{ $totalMenunggu }} pekerjaan perlu ditangani</span>
                        @if ($totalMenunggu > 0)
                            <span aria-hidden="true" class="absolute right-0 top-0 min-w-5 rounded-full bg-wage px-1 text-center text-xs font-bold leading-5 text-ink">{{ $totalMenunggu }}</span>
                        @endif
                    </a>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="min-h-11 rounded-control px-3 text-sm font-semibold hover:bg-brand focus-visible:outline-2 focus-visible:outline-surface">Keluar</button>
                    </form>
                </div>
            </div>
            <div class="flex flex-wrap gap-1 pb-1 text-sm font-semibold">
                @foreach ($menu as [$teks, $route, $pola, $menunggu])
                    <a href="{{ route($route) }}" @if (request()->routeIs($pola)) aria-current="page" @endif class="flex min-h-11 items-center rounded-control px-3 focus-visible:outline-2 focus-visible:outline-surface {{ request()->routeIs($pola) ? 'bg-surface text-ink' : 'hover:bg-brand' }}">
                        {{ $teks }}
                        @if ($menunggu > 0)
                            <span class="ml-1.5 rounded-full bg-wage px-2 text-xs font-bold leading-5 text-ink">{{ $menunggu }}<span class="sr-only"> menunggu</span></span>
                        @endif
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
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