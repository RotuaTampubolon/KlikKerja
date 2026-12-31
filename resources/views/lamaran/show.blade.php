<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lamaran - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('applications.index') }}" class="inline-flex min-h-11 items-center gap-1 rounded-control pr-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="left" />Lamaran Saya</a>

        @if (session('success'))
            <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert variant="danger">{{ $errors->first() }}</x-ui.alert>
        @endif

        <article class="overflow-hidden rounded-card bg-surface shadow-soft">
            <x-category-cover :category="$application->job?->category" class="aspect-[4/1] w-full" />
            <div class="p-5 sm:p-8">
            <div class="flex flex-col items-start gap-3 sm:flex-row sm:gap-4">
                <div class="min-w-0 flex-1">
                    <h1 class="text-3xl font-semibold leading-tight tracking-tight">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</h1>
                    @if ($application->job)
                        <p class="mt-1 text-base"><strong>{{ $application->job->wageLabel() }}</strong> {{ mb_strtolower($application->job->wage_unit->label()) }}</p>
                        <p class="mt-1 text-base text-muted">{{ $application->job->region->label() }}. {{ $application->job->workDateLabel() }}, <span class="whitespace-nowrap">{{ $application->job->workTimeLabel() }}</span></p>
                    @endif
                </div>
                <x-application-status :status="$application->status" />
            </div>

            @if (($application->job?->is_hidden || $application->job?->user->currentRestriction()) && $application->status !== \App\Enums\ApplicationStatus::Rejected)
                <x-ui.alert class="mt-6" variant="warning" :title="$application->job->is_hidden ? 'Lowongan ini diturunkan Admin' : 'Akun pemberi kerja dibatasi Admin'">
                    Berhati-hatilah sebelum datang atau menghubungi pemberi kerja, dan jangan membayar apa pun. <a href="{{ route('help.index') }}" class="font-semibold underline underline-offset-2">Tanya lewat Pusat Bantuan</a> kalau ragu.
                </x-ui.alert>
            @elseif ($application->job && ! $application->status->isFinal() && $application->job->status === \App\Enums\JobStatus::Closed)
                <x-ui.alert class="mt-6" variant="info" title="Lowongan sudah ditutup">
                    Lamaran baru tidak diterima lagi, tetapi pemberi kerja masih bisa memutuskan lamaran Anda.
                </x-ui.alert>
            @elseif ($application->job && ! $application->status->isFinal() && $application->job->sudahLewat())
                <x-ui.alert class="mt-6" variant="info" title="Tanggal kerja sudah lewat">
                    Lamaran ini belum diputuskan. Sebaiknya cari lowongan lain yang masih aktif.
                </x-ui.alert>
            @endif

            <h2 class="mt-7 border-t border-line pt-5 text-lg font-semibold">Perjalanan lamaran</h2>
            <ol class="mt-4 space-y-5">
                @foreach ([['Terkirim', $application->created_at], ...$application->statusLogs->map(fn ($log) => [$log->to_status->label(), $log->created_at])] as [$tahap, $waktu])
                    <li class="flex gap-3">
                        <span class="grid size-7 shrink-0 place-items-center rounded-full bg-brand text-surface"><x-icon name="check" class="size-4" /></span>
                        <div>
                            <p class="font-bold">{{ $tahap }}</p>
                            <p class="text-sm text-muted">{{ $waktu->timezone('Asia/Jakarta')->translatedFormat('j F Y, H.i') }} WIB</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            @if ($application->status === \App\Enums\ApplicationStatus::Accepted)
                <div class="mt-6 border-t border-line pt-5">
                    <x-ui.button href="{{ route('applications.contact.seeker', $application) }}">Lihat kontak Pemberi Kerja</x-ui.button>
                </div>
            @elseif ($application->status === \App\Enums\ApplicationStatus::Rejected)
                <div class="mt-6 border-t border-line pt-5">
                    <p class="text-base">Lamaran ini tidak diterima. Masih ada lowongan lain yang bisa Anda coba.</p>
                    <x-ui.button href="{{ route('job-postings.public.index') }}" class="mt-3">Cari lowongan lain</x-ui.button>
                </div>
            @else
                <x-ui.alert class="mt-6" variant="info">
                    Kontak Pemberi Kerja baru bisa dibuka setelah lamaran Anda diterima.
                </x-ui.alert>
            @endif
            </div>
        </article>

        {{-- Tetap terbaca walau lowongannya sudah tutup. Alamat lengkap ada di halaman kontak. --}}
        @if ($job = $application->job)
            <section class="rounded-card bg-surface p-5 shadow-soft sm:p-8">
                <h2 class="text-xl font-semibold">Rincian pekerjaan</h2>
                <dl class="mt-4 grid gap-4 sm:grid-cols-3">
                    @foreach ([
                        'Jenis pekerjaan' => str($job->job_type->label())->lower()->ucfirst(),
                        'Dibutuhkan' => $job->worker_count.' orang',
                        'Pembayaran' => $job->payment_method->label().', '.mb_strtolower($job->payment_time->label()),
                    ] as $label => $nilai)
                        <div>
                            <dt class="text-sm text-muted">{{ $label }}</dt>
                            <dd class="mt-0.5 text-base font-semibold">{{ $nilai }}</dd>
                        </div>
                    @endforeach
                </dl>
                <h3 class="mt-6 text-lg font-semibold">Tentang pekerjaan</h3>
                <p class="mt-1 max-w-prose whitespace-pre-line wrap-anywhere text-base leading-7">{{ $job->description }}</p>
                @if ($job->requirements)
                    <h3 class="mt-6 text-lg font-semibold">Persyaratan</h3>
                    <p class="mt-1 max-w-prose whitespace-pre-line wrap-anywhere text-base leading-7">{{ $job->requirements }}</p>
                @endif
            </section>

            {{-- Halaman lowongannya hilang setelah ditutup, jadi laporan juga bisa dikirim dari sini. --}}
            @include('job-postings._laporkan')
        @endif
    </main>

    <x-site-footer />
</body>
</html>
