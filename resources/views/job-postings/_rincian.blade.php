{{-- Rincian lowongan. Dipakai di halaman publik dan pratinjau. Alamat lengkap sengaja tidak ditampilkan. --}}
<div class="flex items-start gap-4">
    <x-category-icon :category="$job->category" class="sm:size-14" />
    <div class="min-w-0">
        <{{ $tag ?? 'h1' }} class="text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">{{ $job->title }}</{{ $tag ?? 'h1' }}>
        <p class="mt-1 text-base text-muted">{{ $job->category->name }} di {{ $job->region->name }}</p>
    </div>
</div>

<div class="mt-6 rounded-card bg-wage px-5 py-4 text-ink">
    <p><span class="text-3xl font-extrabold tracking-tight">{{ $job->wageLabel() }}</span> <span class="text-base font-semibold">{{ mb_strtolower($job->wage_unit->label()) }}</span></p>
    <p class="mt-1 text-base">Dibayar {{ mb_strtolower($job->payment_method->label()) }}, {{ mb_strtolower($job->payment_time->label()) }}</p>
</div>

<dl class="mt-6 grid gap-5 sm:grid-cols-2">
    @foreach ([
        ['calendar', 'Tanggal kerja', $job->workDateLabel()],
        ['clock', 'Jam kerja', $job->workTimeLabel()],
        ['users', 'Dibutuhkan', $job->worker_count.' orang'],
        ['briefcase', 'Jenis pekerjaan', $job->job_type->label()],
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

<section class="mt-7 border-t border-line pt-5">
    <h2 class="text-lg font-bold">Tentang pekerjaan</h2>
    <p class="mt-2 max-w-prose whitespace-pre-line text-base leading-7">{{ $job->description }}</p>
</section>

@if ($job->requirements)
    <section class="mt-6 border-t border-line pt-5">
        <h2 class="text-lg font-bold">Persyaratan</h2>
        <p class="mt-2 max-w-prose whitespace-pre-line text-base leading-7">{{ $job->requirements }}</p>
    </section>
@endif
