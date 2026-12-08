<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->title }} - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('job-postings.public.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Semua Lowongan
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs sm:text-sm text-gray-500">
            <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
            <span class="mx-1.5">/</span>
            <a href="{{ route('job-postings.public.index') }}" class="hover:text-gray-700">Lowongan</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">{{ $job->title }}</span>
        </nav>

        <article class="rounded-xl bg-white p-6 shadow sm:p-8">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $job->title }}</h1>
            <p class="mt-1.5 text-sm text-gray-600">{{ $job->category->name }} &bull; {{ $job->region->name }}</p>

            <dl class="mt-6 grid gap-4 rounded-lg border border-gray-100 bg-gray-50 p-4 sm:grid-cols-2 text-sm">
                <div><dt class="text-xs text-gray-500">Jenis pekerjaan</dt><dd class="mt-0.5 font-medium text-gray-900">{{ $job->job_type->label() }}</dd></div>
                <div><dt class="text-xs text-gray-500">Tanggal</dt><dd class="mt-0.5 font-medium text-gray-900">{{ $job->work_date }}</dd></div>
                <div><dt class="text-xs text-gray-500">Jumlah pekerja</dt><dd class="mt-0.5 font-medium text-gray-900">{{ $job->worker_count }} orang</dd></div>
                <div><dt class="text-xs text-gray-500">Upah</dt><dd class="mt-0.5 font-semibold text-blue-600">Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</dd></div>
            </dl>

            <div class="mt-6 border-t border-gray-100 pt-6">
                <h2 class="text-base font-semibold text-gray-900">Deskripsi Pekerjaan</h2>
                <p class="mt-2 whitespace-pre-line text-sm text-gray-700 leading-relaxed">{{ $job->description }}</p>
            </div>

            @if ($job->requirements)
                <div class="mt-6">
                    <h2 class="text-base font-semibold text-gray-900">Persyaratan</h2>
                    <p class="mt-2 whitespace-pre-line text-sm text-gray-700 leading-relaxed">{{ $job->requirements }}</p>
                </div>
            @endif
        </article>

        @auth
            <form action="{{ route('reports.store') }}" method="POST" class="mt-6 rounded-xl border border-red-100 bg-white p-6 shadow">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <h2 class="text-base font-semibold text-gray-900">Laporkan lowongan</h2>
                <p class="mt-1 text-xs text-gray-500">Laporkan jika lowongan ini mencurigakan atau melanggar ketentuan.</p>
                <select name="reason" required
                        class="mt-3 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    @foreach (\App\Enums\ReportReason::cases() as $reason)
                        <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                    @endforeach
                </select>
                <textarea name="description" rows="3"
                          class="mt-3 w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                          placeholder="Keterangan tambahan (opsional)"></textarea>
                <div class="mt-3 flex justify-end">
                    <button class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                        Kirim laporan
                    </button>
                </div>
            </form>
        @endauth
    </main>
</body>
</html>
