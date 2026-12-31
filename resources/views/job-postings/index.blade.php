<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lowongan Saya - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Lowongan Saya"
            description="Kelola lowongan pekerjaan yang telah Anda buat."
        >
            <x-ui.button href="{{ route('job-postings.create') }}">Buat lowongan</x-ui.button>
        </x-ui.page-header>

        @if (session('success'))
            <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
        @endif

        @if ($perluDikabari->isNotEmpty())
            <x-ui.alert variant="warning" title="Jadwal atau alamat berubah. Kabari pekerja yang sudah diterima.">
                <ul class="mt-2 divide-y divide-warning/20">
                    @foreach ($perluDikabari as $lamaran)
                        @php
                            $pekerja = $lamaran->seekerProfile->user;
                            $pesan = "Halo {$pekerja->name}, jadwal atau alamat \"{$lamaran->job->title}\" di KlikKerja berubah.\n"
                                ."Jadwal: {$lamaran->job->workDateLabel()}, {$lamaran->job->workTimeLabel()}\n"
                                ."Alamat: {$lamaran->job->location_detail}, {$lamaran->job->region->label()}";
                        @endphp
                        <li class="flex flex-wrap items-center justify-between gap-x-4 gap-y-2 py-2">
                            <span class="font-semibold wrap-anywhere">{{ $pekerja->name }}</span>
                            @if ($pekerja->whatsapp_number)
                                <x-ui.button href="https://wa.me/{{ $pekerja->whatsapp_number }}?text={{ rawurlencode($pesan) }}" target="_blank" rel="noopener noreferrer" variant="secondary">Kabari lewat WhatsApp</x-ui.button>
                            @else
                                <span>Nomor WhatsApp belum tersedia</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        @error('status')
            <x-ui.alert variant="danger">{{ $message }}</x-ui.alert>
        @enderror

        @if ($jobPostings->count() > 0)
            <ul class="space-y-4">
                @foreach ($jobPostings as $job)
                    <li class="rounded-card bg-surface shadow-soft p-5">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div class="flex min-w-0 items-start gap-4">
                                <x-category-cover :category="$job->category" class="aspect-square w-20 rounded-control sm:aspect-[4/3] sm:w-32" />
                                <div class="min-w-0">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h2 class="text-2xl font-semibold leading-7">
                                            {{-- Halaman publiknya hanya ada selama lowongan aktif dan tidak diturunkan Admin. --}}
                                            @if ($job->status === \App\Enums\JobStatus::Active && ! $job->is_hidden)
                                                <a href="{{ route('job-postings.public.show', $job) }}" class="underline decoration-1 underline-offset-4 hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $job->title }}</a>
                                            @else
                                                {{ $job->title }}
                                            @endif
                                        </h2>
                                        @if ($job->status === \App\Enums\JobStatus::Active && $job->sudahLewat())
                                            <x-ui.badge>Sudah lewat</x-ui.badge>
                                        @else
                                            <x-ui.badge :variant="$job->status === \App\Enums\JobStatus::Active ? 'success' : 'neutral'">{{ $job->status->label() }}</x-ui.badge>
                                        @endif
                                        @if ($job->is_hidden)
                                            <x-ui.badge variant="warning">Disembunyikan Admin</x-ui.badge>
                                        @endif
                                    </div>
                                    <p class="mt-2"><x-wage :job="$job" /></p>
                                    <p class="mt-2 text-base text-muted">{{ $job->region?->label() ?? 'Wilayah belum tersedia' }}. {{ $job->workDateLabel() }}, <span class="whitespace-nowrap">{{ $job->workTimeLabel() }}</span>. Butuh {{ $job->worker_count }} orang.</p>
                                    @if ($job->is_hidden && $job->moderasiTerakhir)
                                        <p class="mt-2 whitespace-pre-line wrap-anywhere text-base text-warning">Alasan Admin: {{ $job->moderasiTerakhir->reason }}</p>
                                    @endif
                                </div>
                            </div>

                            <div class="grid shrink-0 grid-cols-2 gap-2 lg:w-72">
                                <x-ui.button href="{{ route('applicants.index', $job) }}" :variant="$job->new_applications_count > 0 ? 'primary' : 'secondary'" class="col-span-2 gap-2">
                                    <x-icon name="users" />{{ $job->applications_count }} pelamar
                                    @if ($job->new_applications_count > 0)
                                        <span class="rounded-full bg-wage px-2 text-sm font-bold text-ink">{{ $job->new_applications_count }} baru</span>
                                    @endif
                                </x-ui.button>
                                <x-ui.button href="{{ route('job-postings.edit', $job) }}" variant="secondary" :class="$job->status === \App\Enums\JobStatus::Active ? 'gap-2' : 'col-span-2 gap-2'"><x-icon name="pencil" />Ubah</x-ui.button>
                                @if ($job->status === \App\Enums\JobStatus::Active)
                                    <form method="POST" action="{{ route('job-postings.close', $job) }}"
                                          onsubmit="return confirm('Tutup lowongan ini? Lowongan tidak menerima lamaran lagi dan tidak dapat dibuka kembali.')">
                                        @csrf
                                        @method('PATCH')
                                        <x-ui.button type="submit" variant="secondary" class="w-full">Tutup</x-ui.button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>

            <x-ui.pagination :paginator="$jobPostings" />
        @else
            <x-ui.empty-state
                title="Belum ada lowongan"
                description="Anda belum membuat lowongan pekerjaan. Mulai buat lowongan untuk menemukan pekerja yang sesuai."
            >
                <x-ui.button href="{{ route('job-postings.create') }}">Buat lowongan pertama</x-ui.button>
            </x-ui.empty-state>
        @endif
    </main>

    <x-site-footer />
</body>
</html>
