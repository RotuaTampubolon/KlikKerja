<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Bantuan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <main class="mx-auto max-w-4xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header title="Tiket Bantuan Saya" />

        <ul class="divide-y divide-line border-y border-line">
            @forelse ($tickets as $ticket)
                <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <h2 class="text-lg font-semibold">{{ $ticket->subject }}</h2>
                        <p class="mt-2 whitespace-pre-line text-base leading-6 text-muted">{{ $ticket->message }}</p>
                        <a href="{{ route('support-tickets.show', $ticket->id) }}" class="mt-2 inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat Detail</a>
                    </div>
                    <x-ui.badge>{{ $ticket->status->value ?? $ticket->status }}</x-ui.badge>
                </li>
            @empty
                <li class="py-5">
                    <x-ui.empty-state title="Belum ada tiket bantuan." />
                </li>
            @endforelse
        </ul>
    </main>
</body>
</html>
