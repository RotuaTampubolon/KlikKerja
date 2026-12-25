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

    @if ($errors->any())
        <x-ui.alert variant="danger" title="Periksa kembali informasi yang dimasukkan.">
            <ul class="mt-2 list-disc space-y-1 pl-5 text-base">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-ui.alert>
    @endif

    <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
        <h2 class="text-xl font-semibold">Informasi laporan</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-muted">Pelapor</dt>
                <dd class="mt-1 text-base font-medium">{{ $report->user->name }}</dd>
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
                    <dd class="mt-1 text-xl font-semibold">{{ $job->title }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Kategori</dt>
                    <dd class="mt-1 text-base">{{ $job->category->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Wilayah</dt>
                    <dd class="mt-1 text-base">{{ $job->region->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Status lowongan</dt>
                    <dd class="mt-1 text-base">{{ $job->status->label() }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-muted">Tanggal kerja</dt>
                    <dd class="mt-1 text-base">{{ $job->work_date }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-sm text-muted">Deskripsi lowongan</dt>
                    <dd class="mt-1 whitespace-pre-line text-base leading-6">{{ $job->description }}</dd>
                </div>
            </dl>

            <div class="mt-5 grid gap-5 lg:grid-cols-3">
                @if (! $job->is_hidden && $job->status !== \App\Enums\JobStatus::Unpublished)
                    <form action="{{ route('admin.job-postings.hide', $job) }}" method="POST" class="grid content-start gap-3">
                        @csrf
                        <x-ui.textarea
                            id="hide-reason"
                            name="reason"
                            label="Alasan menyembunyikan"
                            :value="old('reason')"
                            rows="3"
                            minlength="3"
                            maxlength="2000"
                            required
                        />
                        <x-ui.button type="submit" variant="secondary" class="w-full">Sembunyikan</x-ui.button>
                    </form>
                @endif

                @if ($job->is_hidden && $job->status !== \App\Enums\JobStatus::Unpublished)
                    <form action="{{ route('admin.job-postings.restore', $job) }}" method="POST" class="grid content-start gap-3">
                        @csrf
                        <x-ui.textarea
                            id="restore-reason"
                            name="reason"
                            label="Alasan memulihkan"
                            :value="old('reason')"
                            rows="3"
                            minlength="3"
                            maxlength="2000"
                            required
                        />
                        <x-ui.button type="submit" class="w-full">Pulihkan</x-ui.button>
                    </form>
                @endif

                @if ($job->status !== \App\Enums\JobStatus::Unpublished)
                    <form action="{{ route('admin.job-postings.unpublish', $job) }}" method="POST" class="grid content-start gap-3">
                        @csrf
                        <x-ui.textarea
                            id="unpublish-reason"
                            name="reason"
                            label="Alasan menghapus publikasi"
                            :value="old('reason')"
                            rows="3"
                            minlength="3"
                            maxlength="2000"
                            required
                        />
                        <x-ui.button type="submit" variant="danger" class="w-full">Hapus Publikasi</x-ui.button>
                    </form>
                @endif
            </div>

            @if ($job->status === \App\Enums\JobStatus::Unpublished)
                <x-ui.alert class="mt-5" variant="info">
                    Publikasi lowongan ini sudah dihapus. Tidak ada tindakan publikasi yang tersedia.
                </x-ui.alert>
            @endif
        </section>
    @else
        <section class="rounded-card border border-line bg-surface p-5 text-base text-muted shadow-soft">
            Laporan ini tidak terkait dengan lowongan.
        </section>
    @endif

    @if (! in_array($report->status, [\App\Enums\ReportStatus::Closed, \App\Enums\ReportStatus::Dismissed], true))
        <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
            <h2 class="text-xl font-semibold">Tutup laporan</h2>
            <x-ui.alert class="mt-4" variant="warning" role="note">
                Alasan penutupan belum dapat disimpan karena skema laporan belum menyediakan kolomnya.
                Alasan yang dimasukkan di bawah hanya memenuhi validasi endpoint dan tidak akan tersimpan;
                jangan masukkan informasi sensitif.
            </x-ui.alert>
            <form action="{{ route('admin.reports.close', $report) }}" method="POST" class="mt-5 grid gap-4">
                @csrf
                <x-ui.textarea
                    id="close-reason"
                    name="reason"
                    label="Alasan penutupan (belum tersimpan)"
                    :value="old('reason')"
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
