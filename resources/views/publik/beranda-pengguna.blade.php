@extends('layouts.publik')

@php
    use App\Enums\JobStatus;
    use App\Enums\Role;
    use App\Enums\VerificationStatus;

    $pemberi = $user->role === Role::Employer;
    $terverifikasi = $user->verification_status === VerificationStatus::Verified;
    $namaDepan = str($user->name)->before(' ');
@endphp

@section('konten')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
            <h1 class="text-3xl font-bold sm:text-4xl">
                {{ $pemberi ? "Halo {$namaDepan}, butuh tenaga kerja?" : "Halo {$namaDepan}, mau kerja apa hari ini?" }}
            </h1>

            @if ($pemberi)
                <div class="mt-3 flex flex-wrap items-center justify-between gap-5">
                    <p class="max-w-[52ch] text-lg leading-7 text-muted">Pasang lowongan lengkap dengan upah dan jadwalnya, lalu pilih pelamar yang cocok.</p>
                    <x-ui.button href="{{ route('job-postings.create') }}" class="min-h-12 gap-2 px-6"><x-icon name="plus" />Buat lowongan</x-ui.button>
                </div>
            @else
                <form method="GET" action="{{ route('job-postings.public.index') }}" role="search" class="mt-6 flex items-center gap-2 rounded-card border border-line bg-surface p-1.5 pl-4 shadow-soft focus-within:border-brand">
                    <x-icon name="search" class="size-6 text-muted" />
                    <label for="cari" class="sr-only">Cari lowongan</label>
                    <input id="cari" name="q" type="text" placeholder="Tukang, kasir, bersih rumah" class="min-h-12 min-w-0 flex-1 bg-transparent px-2 text-lg text-ink outline-none placeholder:text-muted">
                    <x-ui.button type="submit" class="min-h-12 sm:px-8">Cari</x-ui.button>
                </form>
            @endif

            @if ($terverifikasi)
                <p class="mt-4 flex items-center gap-2 text-sm text-muted"><x-icon name="shield" class="text-brand" />Akun Anda sudah terverifikasi.</p>
            @endif
        </div>
    </section>

    <div class="mx-auto max-w-6xl space-y-10 px-4 py-8 sm:px-6 sm:py-10">
        @include('publik._pengumuman')

        @if ($user->role === null)
            <x-ui.alert variant="info" title="Pilih peran Anda dulu">
                <p>Tentukan apakah Anda mencari kerja atau menawarkan pekerjaan.</p>
                <x-ui.button href="{{ route('role.show') }}" class="mt-3">Pilih peran</x-ui.button>
            </x-ui.alert>
        @elseif ($user->verification_status === VerificationStatus::Pending)
            <x-ui.alert variant="info" title="Verifikasi sedang diperiksa">Admin sedang memeriksa dokumen Anda. Hasilnya masuk ke halaman Notifikasi.</x-ui.alert>
        @elseif (! $terverifikasi)
            <x-ui.alert variant="warning" title="{{ $pemberi ? 'Verifikasi akun untuk memasang lowongan' : 'Verifikasi akun untuk mulai melamar' }}">
                <p>Siapkan nomor WhatsApp dan foto KTP Anda.</p>
                <x-ui.button href="{{ route('verifikasi.show') }}" class="mt-3">Lengkapi verifikasi akun</x-ui.button>
            </x-ui.alert>
        @endif

        @if ($pemberi && $terverifikasi)
            @if ($myJobs->isNotEmpty())
            <section>
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-2xl font-bold">Lowongan Anda</h2>
                    <a href="{{ route('job-postings.index') }}" class="flex min-h-11 items-center whitespace-nowrap px-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kelola</a>
                </div>
                <ul class="mt-3 space-y-3">
                    @foreach ($myJobs as $job)
                        <li class="flex flex-wrap items-center gap-4 rounded-card border border-line bg-surface p-4 sm:flex-nowrap sm:p-5">
                            <x-category-cover :category="$job->category" class="size-16 rounded-control" />
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="text-lg font-bold leading-6">{{ $job->title }}</h3>
                                    @if ($job->is_hidden)
                                        <x-ui.badge variant="warning">Disembunyikan Admin</x-ui.badge>
                                    @elseif ($job->status === JobStatus::Active && $job->sudahLewat())
                                        <x-ui.badge>Sudah lewat</x-ui.badge>
                                    @else
                                        <x-ui.badge :variant="$job->status === JobStatus::Active ? 'success' : 'neutral'">{{ $job->status->label() }}</x-ui.badge>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm text-muted">{{ $job->region->label() }}, {{ $job->workDateLabel() }}</p>
                                <p class="mt-1 flex items-center gap-2 text-base"><strong>{{ $job->applications_count }}</strong> pelamar
                                    @if ($job->new_applications_count > 0)
                                        <x-ui.badge variant="danger">{{ $job->new_applications_count }} baru</x-ui.badge>
                                    @endif
                                </p>
                            </div>
                            <x-ui.button href="{{ route('applicants.index', $job) }}" :variant="$job->new_applications_count > 0 ? 'primary' : 'secondary'" class="max-sm:w-full">Lihat pelamar</x-ui.button>
                        </li>
                    @endforeach
                </ul>
            </section>
            @else
                <x-ui.empty-state title="Anda belum punya lowongan" description="Lowongan yang Anda pasang dan jumlah pelamarnya akan tampil di sini.">
                    <x-ui.button href="{{ route('job-postings.create') }}">Buat lowongan pertama</x-ui.button>
                </x-ui.empty-state>
            @endif
        @endif

        @if ($myApplications->isNotEmpty())
            <section>
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-2xl font-bold">Lamaran terakhir Anda</h2>
                    <a href="{{ route('applications.index') }}" class="flex min-h-11 items-center whitespace-nowrap px-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat semua</a>
                </div>
                <ul class="mt-3 divide-y divide-line rounded-card border border-line bg-surface">
                    @foreach ($myApplications as $application)
                        <li class="relative flex flex-wrap items-center justify-between gap-x-4 gap-y-2 p-4 sm:px-5">
                            <a href="{{ route('applications.show', $application) }}" class="text-base font-bold outline-none after:absolute after:inset-0 hover:underline focus-visible:after:outline-2 focus-visible:after:outline-brand">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</a>
                            <x-application-status :status="$application->status" />
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        {{-- Untuk mencari kerja, jadi tidak ditampilkan ke pemberi kerja. --}}
        @unless ($pemberi)
        @if ($latestJobs->isNotEmpty())
            <section>
                <div class="flex items-center justify-between gap-4">
                    <h2 class="text-2xl font-bold">Lowongan terbaru</h2>
                    <a href="{{ route('job-postings.public.index') }}" class="flex min-h-11 items-center whitespace-nowrap px-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat semua</a>
                </div>
                <ul class="mt-3 space-y-3">
                    @foreach ($latestJobs as $job)
                        <li><x-job-card :job="$job" :applied="in_array($job->id, $appliedJobIds)" /></li>
                    @endforeach
                </ul>
            </section>
        @else
            <x-ui.empty-state title="Belum ada lowongan" description="Lowongan baru akan langsung tampil di sini." />
        @endif

        @include('publik._kategori')
        @endunless
    </div>
@endsection
