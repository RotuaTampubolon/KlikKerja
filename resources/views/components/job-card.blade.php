{{-- Kartu lowongan. Seluruh kartu bisa ditekan lewat tautan judul. Butuh relasi category dan region. --}}
@props(['job', 'applied' => false])

<article {{ $attributes->class('group relative flex h-full flex-col overflow-hidden rounded-card border border-line bg-surface transition-colors focus-within:border-brand hover:border-brand') }}>
    <div class="flex flex-1 flex-col gap-4 p-5">
        <div class="flex items-start gap-3">
            <x-category-icon :category="$job->category" />
            <div class="min-w-0">
                <h3 class="text-lg font-bold leading-6">
                    <a href="{{ route('job-postings.public.show', $job) }}" class="outline-none after:absolute after:inset-0 after:rounded-card group-hover:text-brand focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 focus-visible:after:outline-brand">{{ $job->title }}</a>
                </h3>
                <p class="mt-1 text-sm text-muted">{{ $job->category->name }}</p>
            </div>
        </div>

        <ul class="mt-auto space-y-1.5 text-sm text-ink">
            <li class="flex items-center gap-2"><x-icon name="pin" class="size-4 text-muted" />{{ $job->region->name }}</li>
            <li class="flex items-center gap-2"><x-icon name="calendar" class="size-4 text-muted" />{{ $job->workDateLabel() }}, {{ $job->workTimeLabel() }}</li>
            <li class="flex items-center gap-2"><x-icon name="users" class="size-4 text-muted" />Butuh {{ $job->worker_count }} orang, {{ mb_strtolower($job->job_type->label()) }}</li>
        </ul>
    </div>

    <div class="flex items-center justify-between gap-2 bg-wage px-5 py-3 text-ink">
        <p><span class="text-xl font-extrabold tracking-tight">{{ $job->wageLabel() }}</span> <span class="text-sm font-medium">{{ mb_strtolower($job->wage_unit->label()) }}</span></p>
        @if ($applied)
            <span class="flex items-center gap-1 text-sm font-bold"><x-icon name="check" class="size-4" />Dilamar</span>
        @endif
    </div>
</article>
