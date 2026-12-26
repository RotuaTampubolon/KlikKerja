{{-- Kartu lowongan bersampul. Seluruh kartu bisa ditekan lewat tautan judul. Butuh relasi category dan region. --}}
@props(['job', 'applied' => false, 'featured' => false])

<article {{ $attributes->class(['group relative flex h-full flex-col overflow-hidden rounded-card bg-surface shadow-soft transition-shadow hover:shadow-lift', 'sm:flex-row' => $featured]) }}>
    <div @class(['relative', 'sm:w-1/2' => $featured])>
        <x-category-cover :category="$job->category" :flip="$job->id % 2 === 0" @class(['w-full', 'aspect-video' => ! $featured, 'aspect-video sm:aspect-auto sm:h-full' => $featured]) />
        @if ($applied)
            <span class="absolute right-3 top-3 flex items-center gap-1 rounded-full bg-surface px-3 py-1 text-sm font-bold text-success"><x-icon name="check" class="size-4" />Dilamar</span>
        @endif
    </div>

    <div @class(['flex flex-1 flex-col', 'p-5' => ! $featured, 'p-6 sm:justify-center sm:p-8' => $featured])>
        <p class="text-sm font-semibold text-brand">{{ $job->category->name }}</p>
        <h3 @class(['mt-1 font-display font-semibold', 'text-[1.375rem] leading-7' => ! $featured, 'text-3xl leading-9' => $featured])>
            <a href="{{ route('job-postings.public.show', $job) }}" class="outline-none after:absolute after:inset-0 after:rounded-card group-hover:underline decoration-1 underline-offset-4 focus-visible:after:outline-2 focus-visible:after:-outline-offset-2 focus-visible:after:outline-brand">{{ $job->title }}</a>
        </h3>
        @if ($featured)
            <p class="mt-2 line-clamp-3 text-base leading-6 text-muted">{{ $job->description }}</p>
        @endif

        <ul class="mt-3 space-y-1 text-sm text-muted">
            <li class="flex items-center gap-2"><x-icon name="pin" class="size-4" />{{ $job->region->name }}</li>
            <li class="flex items-center gap-2"><x-icon name="calendar" class="size-4" />{{ $job->workDateLabel() }}, {{ $job->workTimeLabel() }}</li>
            <li class="flex items-center gap-2"><x-icon name="users" class="size-4" />Butuh {{ $job->worker_count }} orang, {{ mb_strtolower($job->job_type->label()) }}</li>
        </ul>

        <p @class(['pt-4', 'mt-auto' => ! $featured])><x-wage :job="$job" /></p>
    </div>
</article>
