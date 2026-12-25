<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $job->title }} - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto max-w-6xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('job-postings.public.index') }}" class="inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">&larr; Semua lowongan</a>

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

        <div class="grid gap-5 lg:grid-cols-[minmax(0,1fr)_18rem] lg:items-start">
            <article class="rounded-card border border-line bg-surface p-5 shadow-soft sm:p-6">
                <h1 class="text-2xl font-semibold leading-tight tracking-tight sm:text-3xl">{{ $job->title }}</h1>
                <p class="mt-2 text-base text-muted">{{ $job->category->name }} · {{ $job->region->name }}</p>

                <section class="mt-7 border-t border-line pt-5">
                    <h2 class="text-lg font-semibold">Tentang pekerjaan</h2>
                    <p class="mt-2 whitespace-pre-line text-base leading-7 text-muted">{{ $job->description }}</p>
                </section>
                @if ($job->requirements)
                    <section class="mt-6 border-t border-line pt-5">
                        <h2 class="text-lg font-semibold">Persyaratan</h2>
                        <p class="mt-2 whitespace-pre-line text-base leading-7 text-muted">{{ $job->requirements }}</p>
                    </section>
                @endif
            </article>

            <aside class="rounded-card border border-line bg-surface p-5 shadow-soft">
                <h2 class="text-lg font-semibold">Rincian pekerjaan</h2>
                <dl class="mt-4 divide-y divide-line">
                    <div class="py-3 first:pt-0">
                        <dt class="text-sm text-muted">Jenis pekerjaan</dt>
                        <dd class="mt-1 text-base font-medium">{{ $job->job_type->label() }}</dd>
                    </div>
                    <div class="py-3">
                        <dt class="text-sm text-muted">Tanggal</dt>
                        <dd class="mt-1 text-base font-medium">{{ $job->work_date }}</dd>
                    </div>
                    <div class="py-3">
                        <dt class="text-sm text-muted">Jumlah pekerja</dt>
                        <dd class="mt-1 text-base font-medium">{{ $job->worker_count }} orang</dd>
                    </div>
                    <div class="py-3 last:pb-0">
                        <dt class="text-sm text-muted">Upah</dt>
                        <dd class="mt-1 text-base font-semibold">Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</dd>
                    </div>
                </dl>

                {{-- Tombol mengikuti keadaan pengunjung. Hak akses sebenarnya tetap dijaga route dan policy. --}}
                <div class="mt-5 border-t border-line pt-5">
                    @guest
                        <x-ui.button href="{{ route('login') }}" class="w-full">Masuk untuk melamar</x-ui.button>
                    @elseif ($myApplication)
                        <p class="mb-3 text-base text-muted">Anda sudah melamar. Status: <strong class="text-ink">{{ $myApplication->status->label() }}</strong></p>
                        <x-ui.button href="{{ route('applications.show', $myApplication) }}" variant="secondary" class="w-full">Lihat lamaran saya</x-ui.button>
                    @elseif (auth()->user()->role === null)
                        <x-ui.button href="{{ route('role.show') }}" class="w-full">Pilih peran untuk melamar</x-ui.button>
                    @elseif (auth()->user()->role === \App\Enums\Role::Seeker)
                        @if (auth()->user()->verification_status === \App\Enums\VerificationStatus::Verified)
                            <form method="POST" action="{{ route('applications.store', $job) }}">
                                @csrf
                                <x-ui.button type="submit" class="w-full">Lamar pekerjaan ini</x-ui.button>
                            </form>
                        @else
                            <p class="mb-3 text-base text-muted">Selesaikan verifikasi akun sebelum melamar.</p>
                            <x-ui.button href="{{ route('verifikasi.show') }}" class="w-full">Verifikasi akun</x-ui.button>
                        @endif
                    @else
                        <p class="text-base text-muted">Hanya akun Pencari Kerja yang dapat melamar.</p>
                    @endguest
                </div>
            </aside>
        </div>

        @auth
            <form action="{{ route('reports.store') }}" method="POST" class="max-w-2xl rounded-card border border-line bg-surface p-5 shadow-soft">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <h2 class="text-lg font-semibold">Laporkan lowongan</h2>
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
        @endauth
    </main>
</body>
</html>
