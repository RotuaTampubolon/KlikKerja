<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <span class="text-xs sm:text-sm text-gray-500">Pratinjau Lowongan</span>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs sm:text-sm text-gray-500">
            <a href="{{ route('job-postings.index') }}" class="hover:text-gray-700">Lowongan Saya</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Pratinjau</span>
        </nav>

        <h1 class="mb-5 text-2xl font-bold text-gray-900">Pratinjau Lowongan</h1>

        <article class="rounded-xl bg-white p-6 shadow sm:p-8">
            <h2 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $job->title }}</h2>
            <p class="mt-1.5 text-sm text-gray-600">{{ $job->category->name }} &bull; {{ $job->region->name }}</p>

            <div class="mt-5 border-t border-gray-100 pt-5">
                <h3 class="text-sm font-semibold text-gray-900">Deskripsi Pekerjaan</h3>
                <p class="mt-2 whitespace-pre-line text-sm text-gray-700 leading-relaxed">{{ $job->description }}</p>
            </div>

            @if ($job->requirements)
                <div class="mt-5">
                    <h3 class="text-sm font-semibold text-gray-900">Persyaratan</h3>
                    <p class="mt-2 whitespace-pre-line text-sm text-gray-700 leading-relaxed">{{ $job->requirements }}</p>
                </div>
            @endif

            <dl class="mt-6 grid gap-4 rounded-lg border border-gray-100 bg-gray-50 p-4 sm:grid-cols-2 text-sm">
                <div><dt class="text-xs text-gray-500">Jumlah pekerja</dt><dd class="mt-0.5 font-medium text-gray-900">{{ $job->worker_count }} orang</dd></div>
                <div><dt class="text-xs text-gray-500">Jenis</dt><dd class="mt-0.5 font-medium text-gray-900">{{ $job->job_type->label() }}</dd></div>
                <div><dt class="text-xs text-gray-500">Tanggal</dt><dd class="mt-0.5 font-medium text-gray-900">{{ $job->work_date }}</dd></div>
                <div><dt class="text-xs text-gray-500">Upah</dt><dd class="mt-0.5 font-semibold text-blue-600">Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</dd></div>
            </dl>
        </article>

        <form action="{{ route('job-postings.store') }}" method="POST" class="mt-6 flex flex-wrap justify-end gap-3">
            @csrf
            @foreach ($job->getAttributes() as $name => $value)
                @if (! in_array($name, ['id', 'user_id', 'slug', 'status', 'is_hidden'], true) && $value !== null)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endif
            @endforeach
            <a href="{{ route('job-postings.create') }}"
               class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Kembali Mengedit
            </a>
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                Simpan Lowongan
            </button>
        </form>
    </main>
</body>
</html>
