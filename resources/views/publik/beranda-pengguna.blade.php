@extends('layouts.publik')

@php
    use App\Enums\Role;
    use App\Enums\VerificationStatus;

    $pemberi = $user->role === Role::Employer;
    $terverifikasi = $user->verification_status === VerificationStatus::Verified;
    $namaDepan = str($user->name)->before(' ');
@endphp

@section('konten')
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-10">
            <h1 class="text-4xl font-semibold leading-tight tracking-tight sm:text-5xl">
                {{ $pemberi ? "Halo {$namaDepan}, butuh tenaga kerja?" : "Halo {$namaDepan}, mau kerja apa hari ini?" }}
            </h1>

            @if ($pemberi)
                <div class="mt-3 flex flex-wrap items-center justify-between gap-5">
                    <p class="max-w-[52ch] text-lg leading-7 text-muted">Pasang lowongan lengkap dengan upah dan jadwalnya, lalu pilih pelamar yang cocok.</p>
                    <x-ui.button href="{{ route('job-postings.create') }}" class="min-h-12 gap-2 px-6"><x-icon name="plus" />Buat lowongan</x-ui.button>
                </div>
            @else
                <form method="GET" action="{{ route('job-postings.public.index') }}" role="search" class="mt-6 flex items-center gap-2 rounded-full border border-line bg-surface p-1.5 pl-5 shadow-soft focus-within:border-brand">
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

    <div class="mx-auto max-w-6xl space-y-14 px-4 py-8 sm:px-6 sm:py-10">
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
                <x-job-rail title="Lowongan Anda" :href="route('job-postings.index')" link-label="Kelola">
                    @foreach ($myJobs as $job)
                        <li class="w-72 shrink-0 snap-start sm:w-80">
                            <article class="flex h-full flex-col overflow-hidden rounded-card bg-surface shadow-soft">
                                <x-category-cover :category="$job->category" :flip="$job->id % 2 === 0" class="aspect-[5/2] w-full" />
                                <div class="flex flex-1 flex-col p-5">
                                    <h3 class="font-display text-[1.375rem] font-semibold leading-7">{{ $job->title }}</h3>
                                    <p class="mt-1 text-sm text-muted">{{ $job->region->name }}, {{ $job->workDateLabel() }}</p>
                                    <p class="mt-auto flex items-center gap-2 pt-4 text-base"><strong class="text-2xl font-extrabold">{{ $job->applications_count }}</strong> pelamar
                                        @if ($job->new_applications_count > 0)
                                            <x-ui.badge variant="danger">{{ $job->new_applications_count }} baru</x-ui.badge>
                                        @endif
                                    </p>
                                    <x-ui.button href="{{ route('applicants.index', $job) }}" :variant="$job->new_applications_count > 0 ? 'primary' : 'secondary'" class="mt-3 w-full">Lihat pelamar</x-ui.button>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </x-job-rail>
            @else
                <x-ui.empty-state title="Anda belum punya lowongan" description="Lowongan yang Anda pasang dan jumlah pelamarnya akan tampil di sini.">
                    <x-ui.button href="{{ route('job-postings.create') }}">Buat lowongan pertama</x-ui.button>
                </x-ui.empty-state>
            @endif
        @endif

        @if ($latestJobs->isNotEmpty())
            <x-job-rail title="Lowongan terbaru" :href="route('job-postings.public.index')">
                @foreach ($latestJobs as $job)
                    <li class="w-72 shrink-0 snap-start sm:w-80"><x-job-card :job="$job" :applied="in_array($job->id, $appliedJobIds)" /></li>
                @endforeach
            </x-job-rail>
        @else
            <x-ui.empty-state title="Belum ada lowongan" description="Lowongan baru akan langsung tampil di sini." />
        @endif

        @if (! $pemberi && $soonJobs->isNotEmpty())
            <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
                <section>
                    <h2 class="text-3xl font-semibold tracking-tight">Mulai paling dekat</h2>
                    <ul class="mt-4 divide-y divide-line border-y border-line">
                        @foreach ($soonJobs as $job)
                            <li class="group relative flex items-center gap-4 py-5 sm:gap-6">
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-brand">{{ $job->startsInLabel() }}</p>
                                    <h3 class="mt-1 font-display text-[1.375rem] font-semibold leading-7"><a href="{{ route('job-postings.public.show', $job) }}" class="outline-none decoration-1 underline-offset-4 after:absolute after:inset-0 group-hover:underline focus-visible:after:outline-2 focus-visible:after:outline-brand">{{ $job->title }}</a></h3>
                                    <p class="mt-1 text-base text-muted">{{ $job->region->name }}, {{ $job->workTimeLabel() }}</p>
                                    <x-wage :job="$job" class="mt-3" />
                                </div>
                                <x-category-cover :category="$job->category" :flip="$job->id % 2 === 0" class="aspect-[4/3] w-28 rounded-card sm:aspect-video sm:w-56" />
                            </li>
                        @endforeach
                    </ul>
                </section>

                <aside class="rounded-card bg-surface p-5 shadow-soft">
                    <h2 class="flex items-center gap-2 text-xl font-semibold"><x-icon name="file" class="text-brand" />Lamaran terakhir Anda</h2>
                    @forelse ($myApplications as $application)
                        <div class="relative mt-4 border-t border-line pt-4">
                            <a href="{{ route('applications.show', $application) }}" class="text-base font-bold outline-none after:absolute after:inset-0 hover:underline focus-visible:after:outline-2 focus-visible:after:outline-brand">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</a>
                            <p class="mt-2"><x-application-status :status="$application->status" /></p>
                        </div>
                    @empty
                        <p class="mt-3 text-base leading-6 text-muted">Belum ada. Setelah Anda melamar, perkembangannya tampil di sini.</p>
                    @endforelse
                    @if ($myApplications->isNotEmpty())
                        <a href="{{ route('applications.index') }}" class="mt-4 inline-flex min-h-11 items-center font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat semua lamaran</a>
                    @endif
                </aside>
            </div>
        @endif

        @include('publik._kategori')
    </div>
@endsection
