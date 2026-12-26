<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - KlikKerja</title>
    <x-head-assets />
</head>
<body class="grid min-h-screen bg-surface font-sans text-ink antialiased lg:grid-cols-2">
    <main class="mx-auto w-full max-w-md self-center px-4 py-10">
        <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-logo /></a>
        <x-auth-tabs aktif="login" class="mt-6" />

        <section class="mt-8">
            <h1 class="text-4xl font-semibold tracking-tight">Masuk ke KlikKerja</h1>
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

            <x-ui.button href="{{ route('auth.google.redirect') }}" variant="secondary" class="w-full">
                Masuk dengan Google
            </x-ui.button>
        </section>

        <p class="mt-6 text-base text-muted">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Daftar di sini</a>
        </p>
    </main>

    <x-auth-aside />
</body>
</html>
