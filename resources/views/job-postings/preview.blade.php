<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pratinjau Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <main class="mx-auto max-w-4xl px-6 py-10">
        <h1 class="mb-6 text-3xl font-bold">Pratinjau Lowongan</h1>

        <article class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-2xl font-bold">{{ $job->title }}</h2>
            <p class="mt-2 text-gray-600">{{ $job->category->name }} - {{ $job->region->name }}</p>
            <p class="mt-4 whitespace-pre-line">{{ $job->description }}</p>
            @if ($job->requirements)
                <h3 class="mt-6 font-semibold">Persyaratan</h3>
                <p class="mt-2 whitespace-pre-line">{{ $job->requirements }}</p>
            @endif
            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-sm text-gray-500">Jumlah pekerja</dt><dd>{{ $job->worker_count }} orang</dd></div>
                <div><dt class="text-sm text-gray-500">Jenis</dt><dd>{{ $job->job_type->label() }}</dd></div>
                <div><dt class="text-sm text-gray-500">Tanggal</dt><dd>{{ $job->work_date }}</dd></div>
                <div><dt class="text-sm text-gray-500">Upah</dt><dd>Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</dd></div>
            </dl>
        </article>

        <form action="{{ route('job-postings.store') }}" method="POST" class="mt-6 flex justify-end gap-3">
            @csrf
            @foreach ($job->getAttributes() as $name => $value)
                @if (! in_array($name, ['id', 'user_id', 'slug', 'status', 'is_hidden'], true) && $value !== null)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endif
            @endforeach
            <a href="{{ route('job-postings.create') }}" class="rounded-lg border px-5 py-3">Kembali Mengedit</a>
            <button type="submit" class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white">Simpan Lowongan</button>
        </form>
    </main>
</body>
</html>
