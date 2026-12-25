<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pratinjau Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Pratinjau Lowongan"
            description="Pastikan rincian pekerjaan sudah sesuai sebelum disimpan."
        />

        <article class="rounded-card border border-line bg-surface p-5 shadow-soft sm:p-6">
            <h2 class="text-2xl font-semibold tracking-tight">{{ $job->title }}</h2>
            <p class="mt-2 text-base text-muted">{{ $job->category->name }} · {{ $job->region->name }}</p>
            <p class="mt-5 max-w-prose whitespace-pre-line text-base leading-7">{{ $job->description }}</p>
            @if ($job->requirements)
                <section class="mt-6 border-t border-line pt-5">
                    <h3 class="text-lg font-semibold">Persyaratan</h3>
                    <p class="mt-2 whitespace-pre-line text-base leading-7 text-muted">{{ $job->requirements }}</p>
                </section>
            @endif
            <dl class="mt-6 grid gap-4 border-t border-line pt-5 sm:grid-cols-2 lg:grid-cols-4">
                <div><dt class="text-sm text-muted">Jumlah pekerja</dt><dd class="mt-1 text-base font-medium">{{ $job->worker_count }} orang</dd></div>
                <div><dt class="text-sm text-muted">Jenis</dt><dd class="mt-1 text-base font-medium">{{ $job->job_type->label() }}</dd></div>
                <div><dt class="text-sm text-muted">Tanggal</dt><dd class="mt-1 text-base font-medium">{{ $job->work_date }}</dd></div>
                <div><dt class="text-sm text-muted">Upah</dt><dd class="mt-1 text-base font-medium">Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}</dd></div>
            </dl>
        </article>

        <form action="{{ route('job-postings.store') }}" method="POST" class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
            @csrf
            @foreach ($job->getAttributes() as $name => $value)
                @if (! in_array($name, ['id', 'user_id', 'slug', 'status', 'is_hidden'], true) && $value !== null)
                    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                @endif
            @endforeach
            <x-ui.button href="{{ route('job-postings.create') }}" variant="secondary" class="w-full sm:w-fit">Kembali Mengedit</x-ui.button>
            <x-ui.button type="submit" class="w-full sm:w-fit">Simpan Lowongan</x-ui.button>
        </form>
    </main>
</body>
</html>
