{{-- Baris lowongan. Seluruh baris bisa ditekan lewat tautan judul. Butuh relasi category dan region. --}}
@props(['job', 'applied' => false])

<article {{ $attributes->class(['group relative flex gap-4 rounded-card border border-line bg-surface p-4 transition-colors hover:border-brand sm:items-center sm:gap-5 sm:p-5']) }}>
    <x-category-cover :category="$job->category" class="size-16 rounded-control sm:size-20" />

    <div class="flex min-w-0 flex-1 flex-col gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-6">
        <div class="min-w-0">
            <h3 class="text-lg font-bold leading-6">
                <a href="{{ route('job-postings.public.show', $job) }}" class="outline-none decoration-1 underline-offset-4 after:absolute after:inset-0 after:rounded-card group-hover:underline focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 focus-visible:after:outline-brand">{{ $job->title }}</a>
            </h3>
            <p class="mt-1 text-sm font-semibold text-brand">{{ $job->category->name }}, {{ mb_strtolower($job->job_type->label()) }}</p>
            <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-muted">
                <li class="flex items-center gap-1.5"><x-icon name="pin" class="size-4" />{{ $job->region->label() }}</li>
                <li class="flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /><span>{{ $job->workDateLabel() }}, <span class="whitespace-nowrap">{{ $job->workTimeLabel() }}</span></span></li>
                <li class="flex items-center gap-1.5"><x-icon name="users" class="size-4" />Butuh {{ $job->worker_count }} orang</li>
            </ul>
        </div>

        <div class="flex shrink-0 flex-wrap items-center gap-2 sm:flex-col sm:items-end">
            <x-wage :job="$job" />
            @if ($applied)
                <span class="flex items-center gap-1 text-sm font-bold text-success"><x-icon name="check" class="size-4" />Dilamar</span>
            @endif
        </div>
    </div>
</article>
