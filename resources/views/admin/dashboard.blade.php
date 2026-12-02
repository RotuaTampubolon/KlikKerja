<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 p-4">
    <main class="mx-auto max-w-5xl rounded-xl bg-white p-6 shadow">
        {{-- Tulisan "Dashboard Admin" dan "Masuk sebagai" dipertahankan dari versi Rotua: test miliknya memeriksanya --}}
        <h1 class="text-xl font-bold">Dashboard Admin</h1>
        {{-- auth('admin')->user() = Admin yang sedang login --}}
        <p class="mt-1 text-sm text-gray-600">Masuk sebagai {{ auth('admin')->user()->name }}</p>
            <a href="{{ route('admin.users.index') }}" class="mt-4 inline-block text-blue-600 underline">Kelola pengguna</a>

        {{-- Kartu ringkasan. $kartu disusun oleh DashboardStatistik, view hanya menampilkan. --}}
        <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Ringkasan">
            @foreach ($kartu as $k)
                <div class="rounded-xl border border-gray-200 p-4">
                    <p class="text-sm text-gray-500">{{ $k['judul'] }}</p>

                    @if ($k['nilai'] === null)
                        {{-- NULL = data belum tersedia. Bukan 0, supaya tidak menyesatkan. --}}
                        <p class="mt-1 text-lg font-semibold text-gray-400">Belum tersedia</p>
                    @else
                        <p class="mt-1 text-3xl font-bold">{{ $k['nilai'] }}</p>
                    @endif

                    <p class="mt-1 text-xs text-gray-500">{{ $k['keterangan'] }}</p>

                    {{-- Tautan hanya muncul jika halaman rinciannya sudah ada --}}
                    @if ($k['tautan'])
                        <a href="{{ $k['tautan'] }}" class="mt-3 inline-block text-sm font-medium text-blue-600 underline hover:text-blue-800">Buka</a>
                    @endif
                </div>
            @endforeach
        </section>

        <form method="POST" action="{{ route('admin.logout') }}" class="mt-6">
            @csrf
            <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700">Keluar</button>
        </form>
    </main>
</body>
</html>