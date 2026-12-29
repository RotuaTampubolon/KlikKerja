{{-- Sengaja tanpa menu dan layout: keduanya membaca database, yang mungkin justru sedang bermasalah. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Terjadi Kesalahan - KlikKerja</title>
    <x-head-assets />
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <main class="mx-auto max-w-6xl px-4 py-10 sm:px-6">
        <x-logo />
        <h1 class="mt-12 text-3xl font-extrabold tracking-tight">Terjadi kesalahan di server.</h1>
        <p class="mt-3 max-w-prose text-base leading-6 text-muted">Ini bukan kesalahan Anda. Coba lagi beberapa saat lagi.</p>
        <x-ui.button href="{{ url('/') }}" class="mt-6">Kembali ke beranda</x-ui.button>
    </main>
</body>
</html>
