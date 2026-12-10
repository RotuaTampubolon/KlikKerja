<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode Verifikasi - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper px-4 py-8 font-sans text-ink antialiased">
    <main class="w-full max-w-md">
        <p class="mb-4 text-lg font-semibold tracking-tight">KlikKerja Admin</p>
        <section class="rounded-card border border-line bg-surface p-5 shadow-soft sm:p-7">
            <h1 class="text-2xl font-semibold">Kode verifikasi</h1>
            <p class="mt-2 text-base leading-6 text-muted">Masukkan kode 6 digit dari aplikasi authenticator Anda.</p>

            <form method="POST" action="{{ route('admin.2fa.store') }}" class="mt-6 grid gap-4">
                @csrf
                <x-ui.input
                    id="code"
                    name="code"
                    type="text"
                    label="Kode 6 digit"
                    inputmode="numeric"
                    pattern="[0-9]*"
                    maxlength="6"
                    autocomplete="one-time-code"
                    required
                    autofocus
                    class="text-center text-lg tracking-widest"
                />
                <x-ui.button type="submit" class="w-full">Verifikasi</x-ui.button>
            </form>
        </section>
    </main>
</body>
</html>
