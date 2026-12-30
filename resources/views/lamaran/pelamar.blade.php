<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelamar - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-5xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Daftar Pelamar"
            :description="$job->title"
        >
            <a href="{{ route('job-postings.index') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke Lowongan Saya</a>
        </x-ui.page-header>

        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-base text-muted">
            <p><strong class="text-ink">{{ $applicants->total() }}</strong> pelamar, <strong class="text-ink">{{ $diterima }}</strong> dari {{ $job->worker_count }} orang diterima</p>
            <p>{{ $job->workDateLabel() }}, {{ $job->workTimeLabel() }}</p>
            <p>Status: <strong class="text-ink">{{ $job->status === \App\Enums\JobStatus::Active && $job->sudahLewat() ? 'Sudah lewat' : $job->status->label() }}</strong></p>
        </div>

        @if ($halangan && $applicants->contains(fn ($application) => ! $application->status->isFinal()))
            <x-ui.alert variant="warning">{{ $halangan }}</x-ui.alert>
        @endif

        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert variant="danger">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        <div class="space-y-4">
            @forelse ($applicants as $application)
                @php($akunDibatasi = $dibatasi->contains($application->seekerProfile->user_id))
                <article class="flex flex-col gap-5 rounded-card bg-surface shadow-soft p-5 sm:flex-row sm:items-start">
                    <x-avatar :user="$application->seekerProfile->user" />
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="text-xl font-semibold">{{ $application->seekerProfile->user->name ?? 'Nama tidak tersedia' }}</h2>
                            <x-application-status :status="$application->status" />
                            @if ($akunDibatasi)
                                <x-ui.badge variant="danger">Akun dibatasi</x-ui.badge>
                            @endif
                        </div>
                        <p class="mt-1 text-sm text-muted">Melamar {{ $application->created_at->diffForHumans() }}</p>

                        @if ($application->seekerProfile->summary)
                            <p class="mt-3 max-w-prose whitespace-pre-line text-base leading-6">{{ $application->seekerProfile->summary }}</p>
                        @endif

                        <h3 class="mt-4 text-base font-semibold">Pengalaman kerja</h3>
                        <ul class="mt-1 space-y-1 text-base text-muted">
                            @forelse ($application->seekerProfile->workExperiences as $experience)
                                <li>
                                    <span class="font-medium text-ink">{{ $experience->title }}</span>{{ $experience->workplace ? ' di '.$experience->workplace : '' }}
                                    @if ($experience->started_at)
                                        ({{ $experience->started_at->translatedFormat('M Y') }} - {{ $experience->ended_at?->translatedFormat('M Y') ?? 'sekarang' }})
                                    @endif
                                    @if ($experience->description)
                                        <p class="max-w-prose whitespace-pre-line wrap-anywhere text-sm leading-6">{{ $experience->description }}</p>
                                    @endif
                                </li>
                            @empty
                                <li>Belum ada pengalaman yang diisi.</li>
                            @endforelse
                        </ul>
                    </div>

                    @if (!$application->status->isFinal())
                        <div @class(['grid w-full gap-2 sm:w-auto', 'sm:grid-cols-2' => ! $halangan && ! $akunDibatasi])>
                            @unless ($halangan || $akunDibatasi)
                            <form method="POST" action="{{ route('applicants.update', [$job, $application]) }}"
                                  onsubmit="return confirm('Terima pelamar ini? Keputusan tidak dapat diubah.')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="accepted">
                                <x-ui.button type="submit" class="w-full">Terima</x-ui.button>
                            </form>
                            @endunless

                            <form method="POST" action="{{ route('applicants.update', [$job, $application]) }}"
                                  onsubmit="return confirm('Tolak pelamar ini? Keputusan tidak dapat diubah.')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <x-ui.button type="submit" variant="secondary" class="w-full">Tolak</x-ui.button>
                            </form>
                        </div>
                    @elseif ($application->status === \App\Enums\ApplicationStatus::Accepted)
                        <x-ui.button href="{{ route('applications.contact.employer', [$job, $application]) }}">Lihat kontak</x-ui.button>
                    @endif
                </article>
            @empty
                <div class="py-5">
                    <x-ui.empty-state title="Belum ada pelamar untuk lowongan ini." />
                </div>
            @endforelse
        </div>

        <x-ui.pagination :paginator="$applicants" />
    </main>

    <x-site-footer />
</body>
</html>
