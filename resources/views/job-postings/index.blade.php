<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan Saya - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">

    {{-- Header --}}
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="/" class="text-2xl font-bold text-green-700">
                KlikKerja
            </a>

            <span class="text-sm text-gray-500">
                Area Pemberi Kerja
            </span>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="mx-auto max-w-7xl px-6 py-10">

        {{-- Page Heading --}}
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">
                    Lowongan Saya
                </h1>

                <p class="mt-2 text-gray-600">
                    Kelola lowongan pekerjaan yang telah Anda buat.
                </p>
            </div>

            <a href="/lowongan-saya/buat"
               class="inline-flex items-center justify-center rounded-lg bg-green-700 px-5 py-3 font-semibold text-white transition hover:bg-green-800">
                + Buat Lowongan
            </a>
        </div>

        {{-- Job Posting List --}}
        @if ($jobPostings->count() > 0)

            <div class="space-y-4">

                @foreach ($jobPostings as $job)
                    <article class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">

                            {{-- Job Information --}}
                            <div class="flex-1">
                                <h2 class="text-xl font-semibold text-gray-900">
                                    {{ $job->title }}
                                </h2>

                                <div class="mt-2 flex flex-wrap gap-2 text-sm text-gray-500">
                                    <span>
                                        {{ $job->category->name ?? 'Kategori belum tersedia' }}
                                    </span>

                                    <span>•</span>

                                    <span>
                                        {{ $job->region->name ?? 'Wilayah belum tersedia' }}
                                    </span>
                                </div>

                                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">

                                    <div>
                                        <p class="text-sm text-gray-500">Jumlah Pekerja</p>
                                        <p class="font-medium">
                                            {{ $job->worker_count }} orang
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Jenis Pekerjaan</p>
                                        <p class="font-medium">
                                            {{ $job->job_type }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Tanggal Kerja</p>
                                        <p class="font-medium">
                                            {{ $job->work_date }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Upah</p>
                                        <p class="font-medium text-green-700">
                                            Rp{{ number_format((float) $job->wage, 0, ',', '.') }}
                                            /{{ $job->wage_unit }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Metode Pembayaran</p>
                                        <p class="font-medium">
                                            {{ $job->payment_method }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Status</p>

                                        @if ($job->status === 'active')
                                            <span class="mt-1 inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="mt-1 inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                                                {{ ucfirst($job->status) }}
                                            </span>
                                        @endif
                                    </div>

                                </div>
                            </div>

                        </div>

                        <div class="mt-4">
                            <a href="{{ route('job-postings.edit', $job) }}"
                               class="inline-flex rounded-lg border border-green-700 px-4 py-2 text-sm font-semibold text-green-700 hover:bg-green-50">
                                Edit Lowongan
                            </a>
                        </div>
                    </article>
                @endforeach

            </div>

            {{-- Pagination --}}
            <div class="mt-6">
                {{ $jobPostings->links() }}
            </div>

        @else

            {{-- Empty State --}}
            <div class="rounded-xl border border-dashed border-gray-300 bg-white px-6 py-16 text-center">

                <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-3xl">
                    📋
                </div>

                <h2 class="text-xl font-semibold text-gray-900">
                    Belum Ada Lowongan
                </h2>

                <p class="mx-auto mt-2 max-w-md text-gray-500">
                    Anda belum membuat lowongan pekerjaan.
                    Mulai buat lowongan untuk menemukan pekerja yang sesuai.
                </p>

                <a href="/lowongan-saya/buat"
                   class="mt-6 inline-flex items-center justify-center rounded-lg bg-green-700 px-5 py-3 font-semibold text-white transition hover:bg-green-800">
                    Buat Lowongan Pertama
                </a>

            </div>

        @endif

    </main>

</body>
</html>
