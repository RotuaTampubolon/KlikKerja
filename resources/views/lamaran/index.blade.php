<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lamaran Saya - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header title="Lamaran Saya" />

        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <ul class="divide-y divide-line border-y border-line">
            @forelse ($applications as $application)
                <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <a class="text-lg font-semibold text-brand underline-offset-2 hover:text-brand-strong hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand" href="{{ route('applications.show', $application) }}">
                            {{ $application->job?->title ?? 'Lowongan tidak tersedia' }}
                        </a>
                        <p class="mt-1 text-sm text-muted">Dikirim {{ $application->created_at->diffForHumans() }}</p>
                    </div>
                    <x-ui.badge>{{ $application->status->label() }}</x-ui.badge>
                </li>
            @empty
                <li class="py-5">
                    <x-ui.empty-state title="Anda belum melamar lowongan apa pun." />
                </li>
            @endforelse
        </ul>

        <x-ui.pagination :paginator="$applications" />
    </main>
</body>
</html>
