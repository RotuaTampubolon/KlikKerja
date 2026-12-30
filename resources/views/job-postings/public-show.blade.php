<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $job->title }} - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-6xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('job-postings.public.index') }}" class="inline-flex min-h-11 items-center gap-1 rounded-control pr-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="left" />Semua lowongan</a>

        @if (session('success'))
            <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert variant="danger">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_20rem] lg:items-start">
            <article class="overflow-hidden rounded-card bg-surface shadow-soft">
                @include('job-postings._rincian')
            </article>

            <aside class="rounded-card bg-surface shadow-soft p-5 lg:sticky lg:top-24">
                <p class="text-sm text-muted">Pemberi kerja</p>
                <div class="mt-2 flex items-center gap-3">
                    <x-avatar :user="$job->user" />
                    <div class="min-w-0">
                        <p class="text-lg font-bold leading-6">{{ $job->user->employerProfile?->display_name ?? $job->user->name }}</p>
                        @if ($job->user->verification_status === \App\Enums\VerificationStatus::Verified)
                            <p class="mt-1 flex items-center gap-1 text-sm font-semibold text-success"><x-icon name="shield" class="size-4" />Identitas terverifikasi</p>
                        @endif
                    </div>
                </div>
                @if ($profil = $job->user->employerProfile)
                    <p class="mt-3 text-base text-muted">{{ collect([$profil->account_type?->label(), $wilayahPemberi?->labelKota()])->filter()->join(' di ') }}</p>
                    @if ($profil->additional_info)
                        <p class="mt-2 whitespace-pre-line wrap-anywhere text-base leading-6">{{ $profil->additional_info }}</p>
                    @endif
                @endif

                @php($milikSendiri = auth()->id() === (int) $job->user_id)
                {{-- Tombol mengikuti keadaan pengunjung. Hak akses sebenarnya tetap dijaga route dan policy. --}}
                <div class="mt-5 border-t border-line pt-5">
                    @if ($milikSendiri)
                        <p class="text-base font-semibold">Ini lowongan Anda</p>
                        <x-ui.button href="{{ route('applicants.index', $job) }}" class="mt-3 w-full">Lihat pelamar</x-ui.button>
                    @elseif ($myApplication)
                        <p class="mb-3 text-base text-muted">Anda sudah melamar. Status: <strong class="text-ink">{{ $myApplication->status->label() }}</strong></p>
                        <x-ui.button href="{{ route('applications.show', $myApplication) }}" variant="secondary" class="w-full">Lihat lamaran saya</x-ui.button>
                    @elseif ($job->sudahLewat())
                        <p class="text-base font-semibold">Lowongan sudah lewat</p>
                        <p class="mt-1 text-base text-muted">Tanggal kerjanya sudah berlalu, jadi tidak bisa dilamar lagi.</p>
                    @elseif (auth()->guest())
                        <x-ui.button href="{{ route('login') }}" class="w-full">Masuk untuk melamar</x-ui.button>
                    @elseif (auth()->user()->role === null)
                        <x-ui.button href="{{ route('role.show') }}" class="w-full">Pilih peran untuk melamar</x-ui.button>
                    @elseif (auth()->user()->role === \App\Enums\Role::Seeker)
                        @if (auth()->user()->verification_status === \App\Enums\VerificationStatus::Verified)
                            @if (! auth()->user()->seekerProfile?->summary && ! auth()->user()->seekerProfile?->workExperiences()->exists())
                                <p class="mb-3 text-base text-muted">Profil Anda masih kosong. <a href="{{ route('profile.show') }}" class="font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Isi profil</a> supaya pemberi kerja mengenal Anda.</p>
                            @endif
                            {{-- Di HP menempel di bawah layar, supaya tidak perlu menggulir untuk melamar. --}}
                            <form method="POST" action="{{ route('applications.store', $job) }}" class="max-lg:fixed max-lg:inset-x-0 max-lg:bottom-0 max-lg:z-30 max-lg:border-t max-lg:border-line max-lg:bg-surface max-lg:p-3">
                                @csrf
                                <x-ui.button type="submit" class="min-h-12 w-full">Lamar pekerjaan ini</x-ui.button>
                            </form>
                        @else
                            <p class="mb-3 text-base text-muted">Selesaikan verifikasi akun sebelum melamar.</p>
                            <x-ui.button href="{{ route('verifikasi.show') }}" class="w-full">Verifikasi akun</x-ui.button>
                        @endif
                    @else
                        <p class="text-base text-muted">Hanya akun Pencari Kerja yang dapat melamar.</p>
                    @endif
                    @unless ($milikSendiri)
                    <p class="mt-4 text-sm leading-5 text-muted">Alamat lengkap dan nomor WhatsApp terbuka setelah lamaran diterima. Jangan membayar biaya apa pun untuk mendapat pekerjaan.</p>
                    @endunless
                </div>
            </aside>
        </div>

        @if (auth()->check() && ! $milikSendiri)
            {{-- Terbuka sendiri kalau laporan sebelumnya gagal divalidasi, supaya pesannya terlihat. --}}
            <details @if ($errors->hasAny(['reason', 'description'])) open @endif>
                <summary class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-control px-2 text-base font-semibold text-danger hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="flag" />Laporkan lowongan</summary>
            <form action="{{ route('reports.store') }}" method="POST" class="mt-3 max-w-2xl rounded-card bg-surface shadow-soft p-5">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <div class="mt-4 grid gap-4">
                    <x-ui.select id="reason" name="reason" label="Alasan laporan" required>
                        @foreach (\App\Enums\ReportReason::cases() as $reason)
                            <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.textarea
                        id="description"
                        name="description"
                        label="Keterangan tambahan (opsional)"
                        rows="3"
                        placeholder="Jelaskan alasan laporan jika diperlukan"
                    />
                    <x-ui.button type="submit" variant="danger" class="w-full sm:w-fit">Kirim laporan</x-ui.button>
                </div>
            </form>
            </details>
        @endif
    </main>

    <x-site-footer :class="auth()->user()?->role === \App\Enums\Role::Seeker && ! $myApplication && ! $job->sudahLewat() ? 'max-lg:pb-20' : ''" />
</body>
</html>
