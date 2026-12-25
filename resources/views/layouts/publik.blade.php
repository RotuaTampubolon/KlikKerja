<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- @hasSection: jika halaman mengisi @section('judul'), tampilkan "Judul - KlikKerja"; jika tidak, hanya "KlikKerja" --}}
    <title>@hasSection('judul')@yield('judul') - @endif KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">

    <x-user-nav />

    <main class="flex-1">
        @yield('konten')
    </main>

    <x-site-footer />
</body>
</html>