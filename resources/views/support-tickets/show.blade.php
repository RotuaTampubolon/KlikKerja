<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Tiket - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <main class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <article class="rounded-card border border-line bg-surface p-5 shadow-soft sm:p-6">
            <x-ui.page-header title="Detail Tiket Bantuan">
                <x-ui.badge>{{ $supportTicket->status->value ?? $supportTicket->status }}</x-ui.badge>
            </x-ui.page-header>
            <h2 class="mt-5 text-xl font-semibold">{{ $supportTicket->subject }}</h2>
            <p class="mt-3 whitespace-pre-line text-base leading-7 text-muted">{{ $supportTicket->message }}</p>
        </article>

        <a href="{{ route('support-tickets.index') }}" class="inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke Daftar Tiket</a>
    </main>
</body>
</html>
