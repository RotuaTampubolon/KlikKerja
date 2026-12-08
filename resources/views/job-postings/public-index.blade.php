<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan - KlikKerja</title>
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
                <a href="{{ route('applications.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Lamaran Saya
                </a>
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
            <span class="font-medium text-gray-900">Cari Lowongan</span>
        </nav>

        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Cari Lowongan</h1>
        <p class="mt-1 text-sm text-gray-600">Temukan pekerjaan informal yang sesuai di sekitar Anda.</p>

        <form method="GET" class="mt-6 grid gap-3 rounded-xl bg-white p-4 sm:p-5 shadow sm:grid-cols-2 lg:grid-cols-5">
            <input name="q" value="{{ request('q') }}" placeholder="Kata kunci pekerjaan"
                   class="rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <select name="category"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="region"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <option value="">Semua wilayah</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected(request('region') == $region->id)>{{ $region->name }}</option>
                @endforeach
            </select>
            <select name="job_type"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <option value="">Semua jenis</option>
                @foreach ($jobTypes as $type)
                    <option value="{{ $type->value }}" @selected(request('job_type') == $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            <button class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                Cari
            </button>
        </form>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            @forelse ($jobPostings as $job)
                <article class="flex flex-col justify-between rounded-xl bg-white p-5 shadow hover:shadow-md transition-shadow">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-900">
                            <a class="hover:text-blue-600 transition-colors" href="{{ route('job-postings.public.show', $job) }}">
                                {{ $job->title }}
                            </a>
                        </h2>
                        <p class="mt-1.5 text-sm text-gray-600">{{ $job->category->name }} &bull; {{ $job->region->name }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between border-t border-gray-100 pt-3">
                        <p class="text-sm font-semibold text-blue-600">
                            Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}
                        </p>
                        <a href="{{ route('job-postings.public.show', $job) }}"
                           class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center text-sm text-gray-500">
                    Tidak ada lowongan yang ditemukan.
                </div>
            @endforelse
        </div>
        <div class="mt-6">{{ $jobPostings->links() }}</div>
    </main>
</body>
</html>
