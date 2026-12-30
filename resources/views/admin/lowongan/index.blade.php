<x-admin-layout title="Lowongan">
    <x-ui.page-header title="Lowongan" description="Semua lowongan, termasuk yang disembunyikan dari halaman publik." />

    <form method="GET" class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_14rem_auto] sm:items-end">
        <x-ui.input id="q" name="q" type="search" label="Judul lowongan" :value="$q" />
        <x-ui.select id="tampilan" name="tampilan" label="Tampilan">
            <option value="">Semua</option>
            <option value="tampil" @selected($filter === 'tampil')>Tampil di publik</option>
            <option value="tersembunyi" @selected($filter === 'tersembunyi')>Tersembunyi</option>
            <option value="dilaporkan" @selected($filter === 'dilaporkan')>Ada laporan terbuka</option>
        </x-ui.select>
        <x-ui.button type="submit">Cari</x-ui.button>
    </form>

    <ul class="divide-y divide-line rounded-card bg-surface px-5 shadow-soft">
        @forelse ($jobPostings as $job)
            <li class="flex flex-col gap-2 py-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="min-w-0">
                    <a href="{{ route('admin.job-postings.show', $job) }}" class="font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $job->title }}</a>
                    <p class="mt-1 text-base text-muted">{{ $job->user->name }} · {{ $job->category->name }} · {{ $job->region->label() }}</p>
                    <p class="text-sm text-muted">{{ $job->applications_count }} pelamar</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-ui.badge>{{ $job->status->label() }}</x-ui.badge>
                    @if ($job->is_hidden)
                        <x-ui.badge variant="warning">Tersembunyi</x-ui.badge>
                    @endif
                    @if ($job->open_reports_count > 0)
                        <x-ui.badge variant="danger">{{ $job->open_reports_count }} laporan terbuka</x-ui.badge>
                    @endif
                </div>
            </li>
        @empty
            <li class="py-5"><x-ui.empty-state title="Tidak ada lowongan" description="Tidak ada lowongan yang cocok dengan pencarian ini." /></li>
        @endforelse
    </ul>

    <x-ui.pagination :paginator="$jobPostings" />
</x-admin-layout>
