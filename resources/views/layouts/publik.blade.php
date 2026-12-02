<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- @hasSection: jika halaman mengisi @section('judul'), tampilkan "Judul - KlikKerja"; jika tidak, hanya "KlikKerja" --}}
    <title>@hasSection('judul')@yield('judul') - @endif KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">

    {{-- Kepala halaman: dipakai bersama semua halaman publik --}}
    <header class="border-b bg-white">
        <nav class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4" aria-label="Navigasi utama">
            <a href="{{ route('beranda') }}" class="text-lg font-bold">KlikKerja</a>
            <div class="flex items-center gap-5 text-sm">
                <a href="{{ route('cara-kerja') }}" class="text-gray-600 hover:text-gray-900">Cara Kerja</a>

                {{-- @auth / @guest: tampilkan sesuai status login pengguna (guard web) --}}
                @auth
                    {{-- Keluar memakai POST + token CSRF, bukan tautan biasa --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-gray-600 hover:text-gray-900">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800">Masuk</a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- flex-1 membuat isi mengisi ruang kosong, sehingga footer selalu di dasar layar --}}
    <main class="flex-1">
        {{-- Tempat isi khusus tiap halaman --}}
        @yield('konten')
    </main>

    <footer class="border-t bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-3 px-4 py-6 text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} KlikKerja</p>
            <div class="flex gap-5">
                <a href="{{ route('syarat') }}" class="hover:text-gray-800">Syarat &amp; Ketentuan</a>
                <a href="{{ route('privasi') }}" class="hover:text-gray-800">Kebijakan Privasi</a>
            </div>
        </div>
    </footer>
</body>
</html>