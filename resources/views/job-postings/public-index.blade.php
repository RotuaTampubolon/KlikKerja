<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Cari Lowongan"
            description="Pilih pekerjaan yang sesuai dengan wilayah dan jenis kerja Anda."
        />

        <form method="GET" class="grid gap-4 rounded-card border border-line bg-surface p-5 shadow-soft sm:grid-cols-2 lg:grid-cols-5">
            <x-ui.input id="q" name="q" type="text" label="Kata kunci" :value="request('q')" placeholder="Contoh: pegawai warung" />

            <x-ui.select id="category" name="category" label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select id="region" name="region" label="Wilayah">
                <option value="">Semua wilayah</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected(request('region') == $region->id)>{{ $region->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select id="job_type" name="job_type" label="Jenis pekerjaan">
                <option value="">Semua jenis</option>
                @foreach ($jobTypes as $type)
                    <option value="{{ $type->value }}" @selected(request('job_type') == $type->value)>{{ $type->label() }}</option>
                @endforeach
            </x-ui.select>

            <div class="flex items-end">
                <x-ui.button type="submit" class="w-full">Cari lowongan</x-ui.button>
            </div>
        </form>

        <section aria-label="Hasil lowongan">
            <div class="divide-y divide-line border-y border-line">
                @forelse ($jobPostings as $job)
                    <article class="py-5 first:pt-0 last:pb-0">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                            <div>
                                <h2 class="text-xl font-semibold leading-7">
                                    <a class="text-brand underline-offset-2 hover:text-brand-strong hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand" href="{{ route('job-postings.public.show', $job) }}">{{ $job->title }}</a>
                                </h2>
                                <p class="mt-1 text-base text-muted">{{ $job->category->name }} · {{ $job->region->name }}</p>
                            </div>
                            <p class="text-base font-semibold text-ink">
                                Rp{{ number_format((float) $job->wage, 0, ',', '.') }} / {{ $job->wage_unit->label() }}
                            </p>
                        </div>
                    </article>
                @empty
                    <div class="py-5">
                        <x-ui.empty-state title="Tidak ada lowongan yang ditemukan." />
                    </div>
                @endforelse
            </div>
            <x-ui.pagination class="mt-6" :paginator="$jobPostings" />
        </section>
    </main>
</body>
</html>
