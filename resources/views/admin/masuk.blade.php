<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-paper px-4 py-8 font-sans text-ink antialiased">
    <main class="w-full max-w-md">
        <p class="mb-4 text-lg font-semibold tracking-tight">KlikKerja Admin</p>
        <section class="rounded-card border border-line bg-surface p-5 shadow-soft sm:p-7">
            <h1 class="text-2xl font-semibold">Masuk Admin</h1>

            <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 grid gap-4">
                @csrf
                <x-ui.input
                    id="email"
                    name="email"
                    type="email"
                    label="Email"
                    :value="old('email')"
                    required
                    autofocus
                />
                <x-ui.input
                    id="password"
                    name="password"
                    type="password"
                    label="Password"
                    required
                />
                <x-ui.button type="submit" class="mt-2 w-full">Masuk</x-ui.button>
            </form>
        </section>
    </main>
</body>
</html>
