<x-admin-layout title="Detail Laporan">
    <section>
        <p class="text-sm font-semibold text-brand">Laporan #{{ $report->id }}</p>
        <x-ui.page-header title="Detail Laporan">
            <a href="{{ route('admin.reports.index') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke laporan</a>
        </x-ui.page-header>
    </section>

    @if (session('success'))
        <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
    @endif

    <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
        <h2 class="text-xl font-semibold">Informasi laporan</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-muted">Pelapor</dt>
                <dd class="mt-1"><a href="{{ route('admin.users.show', $report->user) }}" class="text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $report->user->name }}</a></dd>
                <dd class="text-sm text-muted">ID pengguna #{{ $report->user_id }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Tanggal laporan</dt>
                <dd class="mt-1 text-base">{{ $report->created_at->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Alasan laporan</dt>
                <dd class="mt-1 text-base">{{ $report->reason->label() }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Prioritas</dt>
                <dd class="mt-1 text-base font-medium">{{ $report->priority->label() }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Status</dt>
                <dd class="mt-1 text-base font-medium">{{ $report->status->label() }}</dd>
            </div>
            @if ($report->handled_at)
                <div>
                    <dt class="text-sm text-muted">Ditangani pada</dt>
                    <dd class="mt-1 text-base">{{ $report->handled_at->format('d/m/Y H:i') }}</dd>
                </div>
            @endif
            @if ($penutupan)
                <div>
                    <dt class="text-sm text-muted">Alasan penutupan</dt>
                    <dd class="mt-1 text-base">{{ $penutupan->meta['reason'] ?? '-' }}</dd>
                    <dd class="text-sm text-muted">oleh {{ $penutupan->actor?->name ?? '(Admin dihapus)' }}</dd>
                </div>
            @endif
            <div class="sm:col-span-2">
                <dt class="text-sm text-muted">Keterangan dari pelapor</dt>
                <dd class="mt-1 whitespace-pre-line text-base leading-6">{{ $report->description ?: 'Tidak ada keterangan tambahan.' }}</dd>
            </div>
        </dl>
    </section>

    @if ($report->reportable instanceof \App\Models\JobPosting)
        @php($job = $report->reportable)
        <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
            <h2 class="text-xl font-semibold">Lowongan yang dilaporkan</h2>
            <dl class="mt-5 grid gap-5 border-b border-line pb-5 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <dt class="text-sm text-muted">Judul lowongan</dt>
                    <dd class="mt-1"><a href="{{ route('admin.job-postings.show', $job) }}" class="text-xl font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $job->title }}</a></dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-muted">Pemilik lowongan</dt>
                    <dd class="mt-1"><a href="{{ route('admin.users.show', $job->user) }}" class="text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $job->user->name }}</a></dd>
                    <dd class="text-sm text-muted">Peringatan dan sanksi diberikan dari halaman pemiliknya.</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Kategori</dt>
                    <dd class="mt-1 text-base">{{ $job->category->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Wilayah</dt>
                    <dd class="mt-1 text-base">{{ $job->region->label() }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Status lowongan</dt>
                    <dd class="mt-1 text-base">{{ $job->status->label() }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Tanggal kerja</dt>
                    <dd class="mt-1 text-base">{{ $job->workDateLabel() }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-muted">Deskripsi lowongan</dt>
                    <dd class="mt-1 whitespace-pre-line text-base leading-6">{{ $job->description }}</dd>
                </div>
            </dl>

            @include('admin.lowongan._tindakan', ['job' => $job])
        </section>
    @else
        <section class="rounded-card border border-line bg-surface p-5 text-base text-muted shadow-soft">
            Laporan ini tidak terkait dengan lowongan.
        </section>
    @endif

    @if (! in_array($report->status, [\App\Enums\ReportStatus::Closed, \App\Enums\ReportStatus::Dismissed], true))
        <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
            <h2 class="text-xl font-semibold">Tutup laporan</h2>
            <form action="{{ route('admin.reports.close', $report) }}" method="POST" class="mt-5 grid gap-4">
                @csrf
                <input type="hidden" name="form" value="close">
                <x-ui.textarea
                    id="close-reason"
                    name="reason"
                    label="Alasan penutupan"
                    :pakai-isian-lama="old('form') === 'close'"
                    rows="3"
                    minlength="3"
                    maxlength="2000"
                    required
                />
                <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Tutup laporan</x-ui.button>
            </form>
        </section>
    @endif
</x-admin-layout>
