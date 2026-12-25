<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper px-4 py-8 font-sans text-ink antialiased">
    <main class="w-full max-w-md">
        <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
            KlikKerja
        </a>
        <section class="mt-5 rounded-card border border-line bg-surface p-6 shadow-soft sm:p-8">
            <h1 class="text-2xl font-semibold tracking-tight">Masuk ke KlikKerja</h1>
            <p class="mt-2 max-w-prose text-base leading-6 text-muted">Masuk untuk mencari atau menawarkan pekerjaan.</p>
            <p class="mt-3 text-sm text-muted">
                Belum tahu langkahnya?
                <a href="{{ route('cara-kerja') }}" class="font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Baca cara kerja KlikKerja</a>
            </p>

            @include('auth.partials.form-masuk')

            <div class="my-6 flex items-center gap-3 text-xs text-muted" aria-hidden="true">
                <span class="h-px flex-1 bg-line"></span>
                atau
                <span class="h-px flex-1 bg-line"></span>
            </div>

            @error('google')
                <x-ui.alert class="mb-4" variant="danger">{{ $message }}</x-ui.alert>
            @enderror

            <x-ui.button href="{{ route('auth.google.redirect') }}" class="w-full">
                Masuk dengan Google
            </x-ui.button>
        </section>

        <p class="mt-5 text-sm text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Daftar</a>
        </p>
    </main>
</body>
</html>
