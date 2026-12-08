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
    <header class="border-b border-gray-200 bg-white">
        <nav class="mx-auto flex max-w-5xl items-center justify-between px-4 py-3.5 sm:px-6" aria-label="Navigasi utama">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 text-lg font-bold text-gray-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span>KlikKerja</span>
            </a>

            <div class="flex items-center gap-3 sm:gap-5 text-sm">
                <a href="{{ route('cara-kerja') }}"
                   class="font-medium {{ request()->routeIs('cara-kerja') ? 'text-blue-600' : 'text-gray-600 hover:text-gray-900' }}">
                    Cara Kerja
                </a>

                {{-- @auth / @guest: tampilkan sesuai status login pengguna (guard web) --}}
                @auth
                    <a href="{{ route('profile.show') }}"
                       class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Profil
                    </a>
                    {{-- Keluar memakai POST + token CSRF, bukan tautan biasa --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-blue-600 px-4 py-2 font-medium text-white hover:bg-blue-700 transition-colors">
                        Masuk
                    </a>
                @endauth
            </div>
        </nav>
    </header>

    {{-- flex-1 membuat isi mengisi ruang kosong, sehingga footer selalu di dasar layar --}}
    <main class="flex-1">
        {{-- Tempat isi khusus tiap halaman --}}
        @yield('konten')
    </main>

    <footer class="border-t border-gray-200 bg-white">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-4 px-4 py-6 sm:px-6 text-sm text-gray-500">
            <div>
                <p class="font-semibold text-gray-900">KlikKerja</p>
                <p class="mt-0.5 text-xs text-gray-500">&copy; {{ date('Y') }} KlikKerja &mdash; Platform pencarian kerja informal.</p>
            </div>
            <div class="flex flex-wrap gap-5 text-xs sm:text-sm">
                <a href="{{ route('cara-kerja') }}" class="hover:text-gray-900">Cara Kerja</a>
                <a href="{{ route('syarat') }}" class="hover:text-gray-900">Syarat &amp; Ketentuan</a>
                <a href="{{ route('privasi') }}" class="hover:text-gray-900">Kebijakan Privasi</a>
            </div>
        </div>
    </footer>
</body>
</html>