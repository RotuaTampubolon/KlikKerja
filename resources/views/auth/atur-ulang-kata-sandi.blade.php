<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Alamat halaman ini berisi token rahasia: jangan ikut terkirim ke situs lain. --}}
    <meta name="referrer" content="no-referrer">
    <title>Kata sandi baru - KlikKerja</title>
    <x-head-assets />
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <main class="mx-auto w-full max-w-[26rem] px-4 py-7 sm:py-16">
        <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-logo /></a>

        <h1 class="mt-7 text-2xl font-bold sm:mt-10">Buat kata sandi baru</h1>

        <form method="POST" action="{{ route('password.update') }}" class="mt-6 grid gap-4 [&_input]:border-muted/70">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-ui.input id="email" name="email" type="email" label="Email" :value="$email" required autocomplete="username" />
            <x-ui.input id="password" name="password" type="password" label="Kata sandi baru" hint="Minimal 8 karakter." minlength="8" required autocomplete="new-password" />
            <x-ui.input id="password_confirmation" name="password_confirmation" type="password" label="Ulangi kata sandi baru" minlength="8" required autocomplete="new-password" />
            <x-ui.button type="submit" class="w-full">Simpan kata sandi</x-ui.button>
        </form>

        <a href="{{ route('password.request') }}" class="mt-3 inline-flex min-h-11 items-center text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Minta tautan baru</a>
    </main>
</body>
</html>
