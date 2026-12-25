<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pratinjau Lowongan - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Pratinjau Lowongan"
            description="Pastikan rincian pekerjaan sudah sesuai sebelum disimpan."
        />

        <article class="rounded-card border border-line bg-surface p-5 sm:p-7">
            @include('job-postings._rincian', ['tag' => 'h2'])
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

    <x-site-footer />
</body>
</html>
