<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lamaran - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('applications.index') }}" class="inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">&larr; Kembali ke daftar lamaran</a>

        <article class="rounded-card border border-line bg-surface p-5 shadow-soft sm:p-6">
            <h1 class="text-2xl font-semibold leading-tight tracking-tight">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</h1>
            <div class="mt-3 flex flex-wrap items-center gap-2 text-sm text-muted">
                <x-ui.badge>{{ $application->status->label() }}</x-ui.badge>
                <span aria-hidden="true">·</span>
                <span>Dikirim {{ $application->created_at->diffForHumans() }}</span>
            </div>

            @if ($application->status === \App\Enums\ApplicationStatus::Accepted)
                <div class="mt-6 border-t border-line pt-5">
                    <x-ui.button href="{{ route('applications.contact.seeker', $application) }}">Lihat kontak Pemberi Kerja</x-ui.button>
                </div>
            @else
                <x-ui.alert class="mt-6" variant="warning">
                    Kontak Pemberi Kerja baru bisa dibuka setelah lamaran Anda diterima.
                </x-ui.alert>
            @endif
        </article>
    </main>
</body>
</html>
