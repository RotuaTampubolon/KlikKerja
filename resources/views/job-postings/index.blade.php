<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lowongan Saya - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <header class="border-b border-line bg-surface">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6">
            <a href="/" class="flex min-h-11 items-center rounded-control px-2 text-lg font-semibold text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">KlikKerja</a>
            <span class="flex min-h-11 items-center text-sm text-muted">Area Pemberi Kerja</span>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Lowongan Saya"
            description="Kelola lowongan pekerjaan yang telah Anda buat."
        >
            <x-ui.button href="{{ route('job-postings.create') }}">Buat Lowongan</x-ui.button>
        </x-ui.page-header>

        @if ($jobPostings->count() > 0)
            <div class="divide-y divide-line border-y border-line">
                @foreach ($jobPostings as $job)
                    <article class="py-5 first:pt-0 last:pb-0">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0">
                                <h2 class="text-xl font-semibold">{{ $job->title }}</h2>
                                <p class="mt-1 text-base text-muted">
                                    {{ $job->category?->name ?? 'Kategori belum tersedia' }} ·
                                    {{ $job->region?->name ?? 'Wilayah belum tersedia' }}
                                </p>

                                <dl class="mt-4 grid gap-x-6 gap-y-3 sm:grid-cols-2 lg:grid-cols-3">
                                    <div>
                                        <dt class="text-sm text-muted">Jumlah Pekerja</dt>
                                        <dd class="mt-1 text-base font-medium">{{ $job->worker_count }} orang</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm text-muted">Jenis Pekerjaan</dt>
                                        <dd class="mt-1 text-base font-medium">{{ $job->job_type->label() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm text-muted">Tanggal Kerja</dt>
                                        <dd class="mt-1 text-base font-medium">{{ $job->work_date }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm text-muted">Upah</dt>
                                        <dd class="mt-1 text-base font-semibold text-brand">Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm text-muted">Metode Pembayaran</dt>
                                        <dd class="mt-1 text-base font-medium">{{ $job->payment_method->label() }}</dd>
                                    </div>
                                    <div>
                                        <dt class="text-sm text-muted">Status</dt>
                                        <dd class="mt-1">
                                            @if ($job->status === \App\Enums\JobStatus::Active)
                                                <x-ui.badge variant="success">{{ $job->status->label() }}</x-ui.badge>
                                            @else
                                                <x-ui.badge>{{ $job->status->label() }}</x-ui.badge>
                                            @endif
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                            <x-ui.button href="{{ route('job-postings.edit', $job) }}" variant="secondary" class="w-full sm:w-fit">Edit Lowongan</x-ui.button>
                        </div>
                    </article>
                @endforeach
            </div>

            <x-ui.pagination :paginator="$jobPostings" />
        @else
            <x-ui.empty-state
                title="Belum Ada Lowongan"
                description="Anda belum membuat lowongan pekerjaan. Mulai buat lowongan untuk menemukan pekerja yang sesuai."
            >
                <x-ui.button href="{{ route('job-postings.create') }}">Buat Lowongan Pertama</x-ui.button>
            </x-ui.empty-state>
        @endif
    </main>
</body>
</html>
