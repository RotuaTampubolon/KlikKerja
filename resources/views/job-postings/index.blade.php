
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Saya - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">

    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>

            <div class="flex items-center gap-3 text-xs sm:text-sm">
                <span class="hidden sm:inline text-gray-500">Area Pemberi Kerja</span>
                <a href="{{ route('profile.show') }}"
                   class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Profil
                </a>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs sm:text-sm text-gray-500">
            <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Lowongan Saya</span>
        </nav>

        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Lowongan Saya</h1>
                <p class="mt-1 text-sm text-gray-600">Kelola lowongan pekerjaan yang telah Anda buat.</p>
            </div>

            <a href="{{ route('job-postings.create') }}"
               class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                + Buat Lowongan
            </a>
        </div>

        @if ($jobPostings->count() > 0)

            <div class="space-y-4">

                @foreach ($jobPostings as $job)
                    <article class="rounded-xl bg-white p-6 shadow">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                            <div class="flex-1">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="text-lg sm:text-xl font-semibold text-gray-900">
                                        {{ $job->title }}
                                    </h2>
                                    @if ($job->status === \App\Enums\JobStatus::Active)
                                        <span class="inline-flex rounded-full bg-green-100 px-3 py-0.5 text-xs font-medium text-green-700">
                                            {{ $job->status->label() }}
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-3 py-0.5 text-xs font-medium text-gray-700">
                                            {{ $job->status->label() }}
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-1.5 flex flex-wrap gap-2 text-sm text-gray-500">
                                    <span>{{ $job->category?->name ?? 'Kategori belum tersedia' }}</span>
                                    <span>&bull;</span>
                                    <span>{{ $job->region?->name ?? 'Wilayah belum tersedia' }}</span>
                                </div>

                                <div class="mt-4 grid grid-cols-1 gap-3 rounded-lg border border-gray-100 bg-gray-50 p-4 sm:grid-cols-2 lg:grid-cols-5 text-sm">

                                    <div>
                                        <p class="text-xs text-gray-500">Jumlah Pekerja</p>
                                        <p class="mt-0.5 font-medium text-gray-900">{{ $job->worker_count }} orang</p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Jenis Pekerjaan</p>
                                        <p class="mt-0.5 font-medium text-gray-900">{{ $job->job_type->label() }}</p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Tanggal Kerja</p>
                                        <p class="mt-0.5 font-medium text-gray-900">{{ $job->work_date }}</p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Upah</p>
                                        <p class="mt-0.5 font-semibold text-blue-600">
                                            Rp{{ number_format((float) $job->wage, 0, ',', '.') }}
                                            /{{ $job->wage_unit->label() }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-gray-500">Metode Pembayaran</p>
                                        <p class="mt-0.5 font-medium text-gray-900">{{ $job->payment_method->label() }}</p>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="mt-4 flex flex-wrap gap-2 border-t border-gray-100 pt-4">
                            <a href="{{ route('job-postings.edit', $job) }}"
                               class="inline-flex rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                Edit Lowongan
                            </a>
                            <a href="{{ route('applicants.index', $job) }}"
                               class="inline-flex rounded-lg bg-blue-50 px-4 py-2 text-sm font-medium text-blue-700 hover:bg-blue-100 transition-colors">
                                Lihat Pelamar
                            </a>
                        </div>
                    </article>
                @endforeach

            </div>

            <div class="mt-6">
                {{ $jobPostings->links() }}
            </div>

        @else

            <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-14 text-center shadow-sm">

                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                    </svg>
                </div>

                <h2 class="text-lg font-semibold text-gray-900">Belum Ada Lowongan</h2>

                <p class="mx-auto mt-1.5 max-w-md text-sm text-gray-600">
                    Anda belum membuat lowongan pekerjaan. Mulai buat lowongan untuk menemukan pekerja yang sesuai.
                </p>

                <a href="{{ route('job-postings.create') }}"
                   class="mt-6 inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                    Buat Lowongan Pertama
                </a>

            </div>

        @endif

    </main>

</body>
</html>
