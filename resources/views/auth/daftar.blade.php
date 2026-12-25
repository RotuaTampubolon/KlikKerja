<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper px-4 py-8 font-sans text-ink antialiased">
    <main class="w-full max-w-md">
        <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
            KlikKerja
        </a>

        <section class="mt-5 rounded-card border border-line bg-surface p-6 shadow-soft sm:p-8">
            <h1 class="text-2xl font-semibold tracking-tight">Daftar di KlikKerja</h1>
            <p class="mt-2 text-base leading-6 text-muted">Buat akun dengan email dan kata sandi.</p>

            @include('auth.partials.daftar')
        </section>

        <p class="mt-5 text-sm text-muted">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Masuk</a>
        </p>
    </main>
</body>
</html>
