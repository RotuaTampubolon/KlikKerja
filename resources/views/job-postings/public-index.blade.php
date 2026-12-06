<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <main class="mx-auto max-w-6xl px-6 py-10">
        <h1 class="text-3xl font-bold">Cari Lowongan</h1>
        <form method="GET" class="mt-6 grid gap-3 rounded-xl bg-white p-5 shadow sm:grid-cols-2 lg:grid-cols-5">
            <input name="q" value="{{ request('q') }}" placeholder="Kata kunci" class="rounded border px-3 py-2">
            <select name="category" class="rounded border px-3 py-2">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <select name="region" class="rounded border px-3 py-2">
                <option value="">Semua wilayah</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected(request('region') == $region->id)>{{ $region->name }}</option>
                @endforeach
            </select>
            <select name="job_type" class="rounded border px-3 py-2">
                <option value="">Semua jenis</option>
                @foreach ($jobTypes as $type)
                    <option value="{{ $type->value }}" @selected(request('job_type') == $type->value)>{{ $type->label() }}</option>
                @endforeach
            </select>
            <button class="rounded bg-green-700 px-4 py-2 font-semibold text-white">Cari</button>
        </form>

        <div class="mt-8 grid gap-4">
            @forelse ($jobPostings as $job)
                <article class="rounded-xl border bg-white p-5">
                    <h2 class="text-xl font-semibold">
                        <a class="text-green-700" href="{{ route('job-postings.public.show', $job) }}">{{ $job->title }}</a>
                    </h2>
                    <p class="mt-2 text-gray-600">{{ $job->category->name }} - {{ $job->region->name }}</p>
                    <p class="mt-3">Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</p>
                </article>
            @empty
                <p class="rounded-xl border border-dashed p-10 text-center text-gray-500">Tidak ada lowongan yang ditemukan.</p>
            @endforelse
        </div>
        <div class="mt-6">{{ $jobPostings->links() }}</div>
    </main>
</body>
</html>
