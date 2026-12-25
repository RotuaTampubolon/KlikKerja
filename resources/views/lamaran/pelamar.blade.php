<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelamar - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto max-w-5xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Daftar Pelamar"
            :description="$job->title"
        >
            <a href="{{ route('job-postings.index') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke Lowongan Saya</a>
        </x-ui.page-header>

        <p class="text-base text-muted">Total pelamar pada halaman ini: {{ $applicants->count() }}</p>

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

        <div class="divide-y divide-line border-y border-line">
            @forelse ($applicants as $application)
                <article class="flex flex-col gap-4 py-5 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <h2 class="text-lg font-semibold">{{ $application->seekerProfile->user->name ?? 'Nama tidak tersedia' }}</h2>
                        <p class="mt-2 text-base text-muted">Tanggal melamar: {{ $application->created_at->format('d-m-Y H:i') }}</p>
                        <p class="mt-2 text-base text-muted">
                            Status:
                            <x-ui.badge>{{ $application->status->label() }}</x-ui.badge>
                        </p>

                        @if ($application->seekerProfile->summary)
                            <p class="mt-3 max-w-prose whitespace-pre-line text-base leading-6">{{ $application->seekerProfile->summary }}</p>
                        @endif

                        <h3 class="mt-4 text-base font-semibold">Pengalaman kerja</h3>
                        <ul class="mt-1 space-y-1 text-base text-muted">
                            @forelse ($application->seekerProfile->workExperiences as $experience)
                                <li>
                                    <span class="font-medium text-ink">{{ $experience->title }}</span>{{ $experience->workplace ? ' di '.$experience->workplace : '' }}
                                    @if ($experience->started_at)
                                        ({{ $experience->started_at->format('m/Y') }} - {{ $experience->ended_at?->format('m/Y') ?? 'sekarang' }})
                                    @endif
                                </li>
                            @empty
                                <li>Belum ada pengalaman yang diisi.</li>
                            @endforelse
                        </ul>
                    </div>

                    @if (!$application->status->isFinal())
                        <div class="grid w-full gap-2 sm:w-auto sm:grid-cols-2">
                            <form method="POST" action="{{ route('applicants.update', [$job, $application]) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="accepted">
                                <x-ui.button type="submit" class="w-full">Terima</x-ui.button>
                            </form>

                            <form method="POST" action="{{ route('applicants.update', [$job, $application]) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <x-ui.button type="submit" variant="danger" class="w-full">Tolak</x-ui.button>
                            </form>
                        </div>
                    @elseif ($application->status === \App\Enums\ApplicationStatus::Accepted)
                        <x-ui.button href="{{ route('applications.contact.employer', [$job, $application]) }}">Lihat kontak</x-ui.button>
                    @else
                        <x-ui.badge variant="neutral">Keputusan sudah diberikan.</x-ui.badge>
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
</body>
</html>
