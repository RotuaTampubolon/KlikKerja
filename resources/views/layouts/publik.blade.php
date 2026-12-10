<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- @hasSection: jika halaman mengisi @section('judul'), tampilkan "Judul - KlikKerja"; jika tidak, hanya "KlikKerja" --}}
    <title>@hasSection('judul')@yield('judul') - @endif KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">

    <header class="border-b border-line bg-surface">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-2 px-4 py-2 sm:px-6" aria-label="Navigasi utama">
            <a href="{{ route('beranda') }}" class="flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">KlikKerja</a>
            <div class="flex flex-wrap items-center gap-x-1 text-sm font-medium">
                <a href="{{ route('cara-kerja') }}" class="flex min-h-11 items-center rounded-control px-3 text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Cara Kerja</a>
                <a href="{{ route('job-postings.public.index') }}" class="flex min-h-11 items-center rounded-control px-3 text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lowongan</a>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="min-h-11 rounded-control px-3 text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex min-h-11 items-center rounded-control bg-brand px-4 text-surface transition-colors hover:bg-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Masuk</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="flex-1">
        @yield('konten')
    </main>

    <footer class="border-t border-line bg-surface">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 py-6 text-sm text-muted sm:px-6">
            <p>&copy; {{ date('Y') }} KlikKerja</p>
            <div class="flex flex-wrap gap-x-5 gap-y-2">
                <a href="{{ route('syarat') }}" class="flex min-h-11 items-center hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Syarat &amp; Ketentuan</a>
                <a href="{{ route('privasi') }}" class="flex min-h-11 items-center hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kebijakan Privasi</a>
            </div>
        </div>
    </footer>
</body>
</html>