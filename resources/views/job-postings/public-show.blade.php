<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $job->title }} - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <main class="mx-auto max-w-4xl px-6 py-10">
        <a href="{{ route('job-postings.public.index') }}" class="text-green-700">&larr; Semua lowongan</a>
        <article class="mt-4 rounded-xl border bg-white p-6">
            <h1 class="text-3xl font-bold">{{ $job->title }}</h1>
            <p class="mt-2 text-gray-600">{{ $job->category->name }} - {{ $job->region->name }}</p>
            <p class="mt-6 whitespace-pre-line">{{ $job->description }}</p>
            @if ($job->requirements)
                <h2 class="mt-6 font-semibold">Persyaratan</h2>
                <p class="mt-2 whitespace-pre-line">{{ $job->requirements }}</p>
            @endif
            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-sm text-gray-500">Jenis pekerjaan</dt><dd>{{ $job->job_type->label() }}</dd></div>
                <div><dt class="text-sm text-gray-500">Tanggal</dt><dd>{{ $job->work_date }}</dd></div>
                <div><dt class="text-sm text-gray-500">Jumlah pekerja</dt><dd>{{ $job->worker_count }} orang</dd></div>
                <div><dt class="text-sm text-gray-500">Upah</dt><dd>Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</dd></div>
            </dl>
        </article>

        @auth
            <form action="{{ route('reports.store') }}" method="POST" class="mt-6 rounded-xl border bg-white p-5">
                @csrf
                <input type="hidden" name="job_id" value="{{ $job->id }}">
                <label class="block font-semibold">Laporkan lowongan</label>
                <select name="reason" required class="mt-3 w-full rounded border px-3 py-2">
                    @foreach (\App\Enums\ReportReason::cases() as $reason)
                        <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                    @endforeach
                </select>
                <textarea name="description" rows="3" class="mt-3 w-full rounded border px-3 py-2" placeholder="Keterangan tambahan (opsional)"></textarea>
                <button class="mt-3 rounded bg-red-600 px-4 py-2 font-semibold text-white">Kirim laporan</button>
            </form>
        @endauth
    </main>
</body>
</html>
