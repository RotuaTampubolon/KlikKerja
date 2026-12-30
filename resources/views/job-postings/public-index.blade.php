<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lowongan - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto w-full max-w-6xl flex-1 space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        @php($menyaring = request()->hasAny(['q', 'category', 'region', 'job_type']) && collect(request()->only(['q', 'category', 'region', 'job_type']))->filter()->isNotEmpty())

        <h1 class="text-3xl font-bold sm:text-4xl">Cari lowongan</h1>

        <form method="GET" role="search" class="grid gap-4 rounded-card bg-surface p-5 shadow-soft sm:grid-cols-2 sm:[&>:first-child]:col-span-2 lg:[&>:first-child]:col-span-1 lg:grid-cols-[minmax(0,1.6fr)_repeat(3,minmax(0,1fr))_auto] lg:items-end">
            <x-ui.input id="q" name="q" type="text" label="Kata kunci" :value="request('q')" placeholder="Contoh: pegawai warung" />

            {{-- Di HP kolom lain disembunyikan di balik "Filter" supaya lowongannya langsung terlihat. --}}
            @php($jumlahFilter = collect(request()->only(['category', 'region', 'job_type']))->filter()->count())
            <details data-filter {{ $jumlahFilter ? 'open' : '' }} class="peer sm:hidden">
                <summary class="flex min-h-11 items-center gap-2 rounded-control text-base font-semibold text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Filter{{ $jumlahFilter ? " ({$jumlahFilter})" : '' }}<x-icon name="right" class="size-4 rotate-90 text-muted" /></summary>
            </details>

            <div class="hidden gap-4 peer-open:grid sm:contents">
            <x-ui.select id="category" name="category" label="Kategori">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.select id="region" name="region" label="Wilayah">
                <option value="">Semua wilayah</option>
                @foreach ($provinces as $province)
                    <optgroup label="{{ $province->name }}">
                        <option value="{{ $province->id }}" @selected(request('region') == $province->id)>Semua {{ $province->name }}</option>
                        @foreach ($province->children as $region)
                            <option value="{{ $region->id }}" @selected(request('region') == $region->id)>{{ $region->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </x-ui.select>

            <x-ui.select id="job_type" name="job_type" label="Jenis pekerjaan">
                <option value="">Semua jenis</option>
                @foreach ($jobTypes as $type)
                    <option value="{{ $type->value }}" @selected(request('job_type') == $type->value)>{{ str($type->label())->lower()->ucfirst() }}</option>
                @endforeach
            </x-ui.select>

            </div>

            <x-ui.button type="submit" class="min-h-12 gap-2 max-lg:self-end lg:col-span-1"><x-icon name="search" />Cari</x-ui.button>
        </form>

        <section aria-label="Hasil lowongan" class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-base text-muted"><strong class="text-ink">{{ $jobPostings->total() }}</strong> lowongan {{ $menyaring ? 'cocok dengan pencarian Anda' : 'tersedia' }}</p>
                @if ($menyaring)
                    <a href="{{ route('job-postings.public.index') }}" class="flex min-h-11 items-center px-2 font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Hapus pencarian</a>
                @endif
            </div>

            @if ($jobPostings->isNotEmpty())
                <ul class="space-y-3">
                    @foreach ($jobPostings as $job)
                        <li><x-job-card :job="$job" :applied="in_array($job->id, $appliedJobIds)" /></li>
                    @endforeach
                </ul>
            @else
                <x-ui.empty-state title="Tidak ada lowongan yang ditemukan." :description="$menyaring ? 'Coba kata kunci lain, atau pilih wilayah yang lebih luas.' : 'Lowongan baru akan tampil di sini.'" />
            @endif

            <x-ui.pagination class="mt-6" :paginator="$jobPostings" />
        </section>
    </main>

    <x-site-footer />
</body>
</html>
