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
            @php($pemilikDibatasi = \App\Models\User::dibatasi()->whereKey($applications->pluck('job.user_id'))->pluck('id'))
            <ul class="space-y-3">
                @foreach ($applications as $application)
                    <li class="relative flex flex-wrap items-center gap-4 sm:flex-nowrap rounded-card bg-surface shadow-soft p-4 transition-shadow hover:shadow-lift sm:p-5">
                        <x-category-cover :category="$application->job?->category" class="aspect-square w-20 rounded-control sm:aspect-[4/3] sm:w-32" />
                        <div class="min-w-0 flex-1">
                            <a class="font-display text-[1.375rem] font-semibold leading-7 outline-none after:absolute after:inset-0 after:rounded-card focus-visible:after:outline-2 focus-visible:after:outline-brand" href="{{ route('applications.show', $application) }}">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</a>
                            @if ($application->job)
                                <p class="mt-1 text-base"><strong>{{ $application->job->wageLabel() }}</strong> {{ mb_strtolower($application->job->wage_unit->label()) }}, {{ $application->job->region->label() }}</p>
                                <p class="mt-1 text-sm text-muted">{{ $application->job->workDateLabel() }}, {{ $application->job->workTimeLabel() }}</p>
                            @endif
                            <x-application-status :status="$application->status" class="mt-2 sm:hidden" />
                            @if ($application->job && $keterangan = match (true) {
                                $application->job->is_hidden && $application->status !== \App\Enums\ApplicationStatus::Rejected => 'Lowongan diturunkan Admin',
                                $pemilikDibatasi->contains($application->job->user_id) && $application->status !== \App\Enums\ApplicationStatus::Rejected => 'Akun pemberi kerja dibatasi Admin',
                                $application->status->isFinal() => null,
                                $application->job->status === \App\Enums\JobStatus::Closed => 'Lowongan sudah ditutup',
                                $application->job->sudahLewat() => 'Tanggal kerja sudah lewat',
                                default => null,
                            })
                                <p class="mt-1 text-sm font-semibold text-warning">{{ $keterangan }}</p>
                            @endif
                            <p class="mt-1 text-sm text-muted">Dikirim {{ $application->created_at->diffForHumans() }}</p>
                        </div>
                        <x-application-status :status="$application->status" class="max-sm:hidden" />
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
