<x-admin-layout :title="$job->title">
    <a href="{{ route('admin.job-postings.index') }}" class="inline-flex min-h-11 items-center gap-1 rounded-control pr-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="left" />Semua lowongan</a>

    @if (session('success'))
        <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
    @endif

    <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
        <h1 class="text-2xl font-semibold">{{ $job->title }}</h1>
        <p class="mt-1 text-base text-muted">
            <a href="{{ route('admin.users.show', $job->user) }}" class="font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $job->user->name }}</a>
            · {{ $job->category->name }} · {{ $job->region->label() }}
        </p>
        <div class="mt-3 flex flex-wrap gap-2">
            <x-ui.badge>{{ $job->status->label() }}</x-ui.badge>
            <x-ui.badge :variant="$job->is_hidden ? 'warning' : 'success'">{{ $job->is_hidden ? 'Tersembunyi' : 'Tidak disembunyikan' }}</x-ui.badge>
            @if ($job->user->currentRestriction())
                <x-ui.badge variant="warning">Tidak tampil: akun pemilik dibatasi</x-ui.badge>
            @endif
        </div>
        <dl class="mt-5 grid gap-4 border-t border-line pt-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'Upah' => $job->wageLabel().' '.mb_strtolower($job->wage_unit->label()),
                'Pembayaran' => $job->payment_method->label().', '.mb_strtolower($job->payment_time->label()),
                'Jadwal' => $job->workDateLabel().', '.$job->workTimeLabel(),
                'Dibutuhkan' => $job->worker_count.' orang',
                'Jenis pekerjaan' => $job->job_type->label(),
                'Alamat lengkap' => $job->location_detail,
            ] as $label => $nilai)
                <div>
                    <dt class="text-sm text-muted">{{ $label }}</dt>
                    <dd class="mt-0.5 wrap-anywhere text-base font-medium">{{ $nilai }}</dd>
                </div>
            @endforeach
        </dl>
        <h2 class="mt-5 text-lg font-semibold">Tentang pekerjaan</h2>
        <p class="mt-1 whitespace-pre-line text-base leading-6">{{ $job->description }}</p>
        @if ($job->requirements)
            <h2 class="mt-5 text-lg font-semibold">Persyaratan</h2>
            <p class="mt-1 whitespace-pre-line text-base leading-6">{{ $job->requirements }}</p>
        @endif
        @include('admin.lowongan._tindakan', ['job' => $job])
    </section>

    <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
        <h2 class="text-xl font-semibold">Laporan</h2>
        <ul class="mt-3 divide-y divide-line">
            @forelse ($job->reports as $report)
                <li class="py-3 text-base">
                    <a href="{{ route('admin.reports.show', $report) }}" class="font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $report->reason->label() }}</a>
                    <span class="text-muted">oleh {{ $report->user->name }} · {{ $report->status->label() }}</span>
                </li>
            @empty
                <li class="py-3 text-base text-muted">Belum ada laporan.</li>
            @endforelse
        </ul>
    </section>

    <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
        <h2 class="text-xl font-semibold">Riwayat moderasi</h2>
        <ul class="mt-3 divide-y divide-line">
            @forelse ($job->moderations as $moderation)
                <li class="py-3">
                    <p class="text-base font-semibold">{{ $moderation->action->label() }}</p>
                    <p class="text-base">{{ $moderation->reason }}</p>
                    <p class="text-sm text-muted">{{ $moderation->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB oleh {{ $moderation->admin?->name ?? '(Admin dihapus)' }}</p>
                </li>
            @empty
                <li class="py-3 text-base text-muted">Belum ada tindakan moderasi.</li>
            @endforelse
        </ul>
    </section>
</x-admin-layout>
