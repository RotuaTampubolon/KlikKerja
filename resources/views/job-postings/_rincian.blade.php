{{-- Rincian lowongan. Dipakai di halaman publik dan pratinjau. Alamat lengkap sengaja tidak ditampilkan. --}}
<x-category-cover :category="$job->category" class="h-40 w-full sm:h-56" />
<div class="p-5 sm:p-9">
<p class="text-base font-semibold text-brand">{{ $job->category->name }} di {{ $job->region->label() }}</p>
<{{ $tag ?? 'h1' }} class="mt-1 text-3xl font-bold sm:text-4xl">{{ $job->title }}</{{ $tag ?? 'h1' }}>

<div class="mt-6 flex flex-wrap items-center gap-x-4 gap-y-2">
    <x-wage :job="$job" besar />
    <p class="text-base text-muted">Dibayar {{ mb_strtolower($job->payment_method->label()) }}, {{ mb_strtolower($job->payment_time->label()) }}</p>
</div>

<dl class="mt-8 grid gap-5 sm:grid-cols-2 border-y border-line py-6">
    @foreach ([
        ['calendar', $job->wage_unit === \App\Enums\WageUnit::PerBulan ? 'Mulai kerja' : 'Tanggal kerja', $job->workDateLabel()],
        ['clock', 'Jam kerja', $job->workTimeLabel()],
        ['users', 'Dibutuhkan', $job->worker_count.' orang'],
        ['briefcase', 'Jenis pekerjaan', str($job->job_type->label())->lower()->ucfirst()],
    ] as [$ikon, $label, $nilai])
        <div class="flex items-start gap-3">
            <x-icon :name="$ikon" class="mt-0.5 text-brand" />
            <div>
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="text-base font-semibold">{{ $nilai }}</dd>
            </div>
        </div>
    @endforeach
</dl>

<section class="mt-8">
    <h2 class="text-2xl font-semibold">Tentang pekerjaan</h2>
    <p class="mt-2 max-w-prose whitespace-pre-line text-lg leading-8">{{ $job->description }}</p>
</section>

@if ($job->requirements)
    <section class="mt-8">
        <h2 class="text-2xl font-semibold">Persyaratan</h2>
        <p class="mt-2 max-w-prose whitespace-pre-line text-lg leading-8">{{ $job->requirements }}</p>
    </section>
@endif
</div>
