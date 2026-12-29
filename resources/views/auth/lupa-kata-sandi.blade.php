<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lupa kata sandi - KlikKerja</title>
    <x-head-assets />
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <main class="mx-auto w-full max-w-[26rem] px-4 py-7 sm:py-16">
        <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-logo /></a>

        <h1 class="mt-7 text-2xl font-bold sm:mt-10">Lupa kata sandi</h1>
        <p class="mt-2 text-base text-muted">Tulis email akun Anda. Kami kirim tautan untuk membuat kata sandi baru.</p>

        @if (session('status'))
            <x-ui.alert class="mt-4" variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="mt-6 grid gap-4 [&_input]:border-muted/70">
            @csrf
            <x-ui.input id="email" name="email" type="email" label="Email" required autocomplete="email" />
            <x-ui.button type="submit" class="w-full">Kirim tautan</x-ui.button>
        </form>

        <a href="{{ route('login') }}" class="mt-3 inline-flex min-h-11 items-center text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke halaman masuk</a>
    </main>
</body>
</html>
