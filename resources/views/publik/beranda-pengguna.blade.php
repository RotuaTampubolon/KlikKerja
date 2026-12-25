@extends('layouts.publik')

@php
    use App\Enums\Role;
    use App\Enums\VerificationStatus;

    $pemberi = $user->role === Role::Employer;
    $terverifikasi = $user->verification_status === VerificationStatus::Verified;
    $namaDepan = str($user->name)->before(' ');
@endphp

@section('konten')
    <section class="bg-brand-strong text-surface">
        <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 sm:py-12">
            <h1 class="text-3xl font-extrabold tracking-tight sm:text-4xl">
                {{ $pemberi ? "Halo {$namaDepan}, butuh tenaga kerja?" : "Halo {$namaDepan}, mau kerja apa hari ini?" }}
            </h1>

            @if ($pemberi)
                <p class="mt-3 max-w-prose text-lg leading-7">Pasang lowongan lengkap dengan upah dan jadwalnya, lalu pilih pelamar yang cocok.</p>
                <a href="{{ route('job-postings.create') }}" class="mt-6 inline-flex min-h-12 items-center gap-2 rounded-control bg-wage px-5 text-base font-bold text-ink hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface"><x-icon name="plus" />Buat lowongan</a>
            @else
                <form method="GET" action="{{ route('job-postings.public.index') }}" role="search" class="mt-6 flex max-w-2xl gap-2 rounded-card bg-surface p-2">
                    <label for="cari" class="sr-only">Cari lowongan</label>
                    <input id="cari" name="q" type="text" placeholder="Contoh: tukang, kasir, bersih rumah" class="min-h-12 min-w-0 flex-1 rounded-control px-3 text-base text-ink placeholder:text-muted focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                    <button type="submit" class="flex min-h-12 items-center gap-2 rounded-control bg-wage px-4 text-base font-bold text-ink hover:brightness-95 sm:px-6 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="search" /><span class="sr-only sm:not-sr-only">Cari</span></button>
                </form>
            @endif

            @if ($terverifikasi)
                <p class="mt-5 flex items-center gap-2 text-sm"><x-icon name="shield" />Akun Anda sudah terverifikasi.</p>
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
                <x-job-rail title="Lowongan Anda" :href="route('job-postings.index')" link-label="Kelola">
                    @foreach ($myJobs as $job)
                        <li class="w-72 shrink-0 snap-start sm:w-80">
                            <article class="flex h-full flex-col gap-4 rounded-card border border-line bg-surface p-5">
                                <div class="flex items-start gap-3">
                                    <x-category-icon :category="$job->category" />
                                    <div class="min-w-0">
                                        <h3 class="text-lg font-bold leading-6">{{ $job->title }}</h3>
                                        <p class="mt-1 text-sm text-muted">{{ $job->workDateLabel() }}</p>
                                    </div>
                                </div>
                                <p class="mt-auto text-base"><strong class="text-2xl font-extrabold">{{ $job->applications_count }}</strong> pelamar
                                    @if ($job->new_applications_count > 0)
                                        <x-ui.badge variant="danger" class="ml-1">{{ $job->new_applications_count }} baru</x-ui.badge>
                                    @endif
                                </p>
                                <x-ui.button href="{{ route('applicants.index', $job) }}" variant="secondary" class="w-full">Lihat pelamar</x-ui.button>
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

        <section class="space-y-4">
            <h2 class="text-2xl font-bold tracking-tight">Cari menurut jenis pekerjaan</h2>
            <ul class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ route('job-postings.public.index', ['category' => $category->id]) }}" class="flex h-full flex-col items-start gap-3 rounded-card border border-line bg-surface p-3 font-semibold hover:border-brand sm:flex-row sm:items-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                            <x-category-icon :category="$category" />{{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
