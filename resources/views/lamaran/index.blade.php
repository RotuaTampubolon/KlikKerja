<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lamaran Saya - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header title="Lamaran Saya" />

        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        @if ($applications->isNotEmpty())
            <ul class="space-y-3">
                @foreach ($applications as $application)
                    <li class="relative flex items-center gap-4 rounded-card border border-line bg-surface p-4 focus-within:border-brand hover:border-brand sm:p-5">
                        <x-category-icon :category="$application->job?->category" />
                        <div class="min-w-0 flex-1">
                            <a class="text-lg font-bold leading-6 outline-none after:absolute after:inset-0 after:rounded-card focus-visible:after:outline-2 focus-visible:after:outline-brand" href="{{ route('applications.show', $application) }}">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</a>
                            @if ($application->job)
                                <p class="mt-1 text-base"><strong>{{ $application->job->wageLabel() }}</strong> {{ mb_strtolower($application->job->wage_unit->label()) }}, {{ $application->job->region->name }}</p>
                            @endif
                            <p class="mt-1 text-sm text-muted">Dikirim {{ $application->created_at->diffForHumans() }}</p>
                        </div>
                        <x-application-status :status="$application->status" />
                    </li>
                @endforeach
            </ul>
        @else
            <x-ui.empty-state title="Anda belum melamar lowongan apa pun." description="Lamaran yang Anda kirim dan perkembangannya akan tampil di sini.">
                <x-ui.button href="{{ route('job-postings.public.index') }}">Cari lowongan</x-ui.button>
            </x-ui.empty-state>
        @endif

        <x-ui.pagination :paginator="$applications" />
    </main>

    <x-site-footer />
</body>
</html>
