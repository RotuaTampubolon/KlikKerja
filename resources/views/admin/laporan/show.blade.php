<x-admin-layout :title="'Laporan #' . $report->id">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('admin.reports.index') }}" class="hover:text-gray-700">Laporan</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">Laporan #{{ $report->id }}</span>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="text-xs font-semibold text-blue-600">Laporan #{{ $report->id }}</p>
            <h1 class="mt-0.5 text-2xl font-bold text-gray-900">Detail Laporan</h1>
        </div>
        <a href="{{ route('admin.reports.index') }}"
           class="rounded-lg border border-gray-300 bg-white px-3.5 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            &larr; Kembali ke laporan
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <section class="rounded-xl bg-white p-6 shadow">
        <h2 class="text-lg font-semibold text-gray-900">Informasi laporan</h2>
        <dl class="mt-5 grid gap-5 sm:grid-cols-2 text-sm">
            <div>
                <dt class="text-xs text-gray-500">Pelapor</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $report->user->name }}</dd>
                <dd class="text-xs text-gray-500">ID pengguna #{{ $report->user_id }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Tanggal laporan</dt>
                <dd class="mt-1 text-gray-900">{{ $report->created_at->format('d/m/Y H:i') }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Alasan laporan</dt>
                <dd class="mt-1 text-gray-900">{{ $report->reason->label() }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Prioritas</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $report->priority->label() }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Status</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $report->status->label() }}</dd>
            </div>
            @if ($report->handled_at)
                <div>
                    <dt class="text-xs text-gray-500">Ditangani pada</dt>
                    <dd class="mt-1 text-gray-900">{{ $report->handled_at->format('d/m/Y H:i') }}</dd>
                </div>
            @endif
            <div class="sm:col-span-2">
                <dt class="text-xs text-gray-500">Keterangan dari pelapor</dt>
                <dd class="mt-1 whitespace-pre-line text-gray-900">{{ $report->description ?: 'Tidak ada keterangan tambahan.' }}</dd>
            </div>
        </dl>
    </section>

    @if ($report->reportable instanceof \App\Models\JobPosting)
        @php($job = $report->reportable)
        <section class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-lg font-semibold text-gray-900">Lowongan yang dilaporkan</h2>
            <dl class="mt-5 grid gap-5 sm:grid-cols-2 text-sm">
                <div class="sm:col-span-2">
                    <dt class="text-xs text-gray-500">Judul lowongan</dt>
                    <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $job->title }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Kategori</dt>
                    <dd class="mt-1 text-gray-900">{{ $job->category->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Wilayah</dt>
                    <dd class="mt-1 text-gray-900">{{ $job->region->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Status lowongan</dt>
                    <dd class="mt-1 text-gray-900">{{ $job->status->label() }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500">Tanggal kerja</dt>
                    <dd class="mt-1 text-gray-900">{{ $job->work_date }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs text-gray-500">Deskripsi lowongan</dt>
                    <dd class="mt-1 whitespace-pre-line text-gray-900">{{ $job->description }}</dd>
                </div>
            </dl>

            <div class="mt-6 grid gap-5 border-t border-gray-200 pt-6 lg:grid-cols-3">
                @if (! $job->is_hidden && $job->status !== \App\Enums\JobStatus::Unpublished)
                    <form action="{{ route('admin.job-postings.hide', $job) }}" method="POST" class="space-y-3">
                        @csrf
                        <label for="hide-reason" class="block text-sm font-medium text-gray-700">Alasan menyembunyikan</label>
                        <textarea id="hide-reason" name="reason" rows="3" required minlength="3" maxlength="2000"
                                  class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-amber-500 focus:outline-none focus:ring-1 focus:ring-amber-500">{{ old('reason') }}</textarea>
                        <button type="submit" class="w-full rounded-lg bg-amber-600 px-4 py-2 text-sm font-medium text-white hover:bg-amber-700 transition-colors">
                            Sembunyikan
                        </button>
                    </form>
                @endif

                @if ($job->is_hidden && $job->status !== \App\Enums\JobStatus::Unpublished)
                    <form action="{{ route('admin.job-postings.restore', $job) }}" method="POST" class="space-y-3">
                        @csrf
                        <label for="restore-reason" class="block text-sm font-medium text-gray-700">Alasan memulihkan</label>
                        <textarea id="restore-reason" name="reason" rows="3" required minlength="3" maxlength="2000"
                                  class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('reason') }}</textarea>
                        <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                            Pulihkan
                        </button>
                    </form>
                @endif

                @if ($job->status !== \App\Enums\JobStatus::Unpublished)
                    <form action="{{ route('admin.job-postings.unpublish', $job) }}" method="POST" class="space-y-3">
                        @csrf
                        <label for="unpublish-reason" class="block text-sm font-medium text-gray-700">Alasan menghapus publikasi</label>
                        <textarea id="unpublish-reason" name="reason" rows="3" required minlength="3" maxlength="2000"
                                  class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500">{{ old('reason') }}</textarea>
                        <button type="submit" class="w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                            Hapus Publikasi
                        </button>
                    </form>
                @endif
            </div>

            @if ($job->status === \App\Enums\JobStatus::Unpublished)
                <p class="mt-5 rounded-lg bg-gray-50 p-3 text-sm text-gray-600">
                    Publikasi lowongan ini sudah dihapus. Tidak ada tindakan publikasi yang tersedia.
                </p>
            @endif
        </section>
    @else
        <section class="rounded-xl bg-white p-6 text-sm text-gray-600 shadow">
            Laporan ini tidak terkait dengan lowongan.
        </section>
    @endif

    @if (! in_array($report->status, [\App\Enums\ReportStatus::Closed, \App\Enums\ReportStatus::Dismissed], true))
        <section class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-lg font-semibold text-gray-900">Tutup laporan</h2>
            <div role="note" class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                Alasan penutupan belum dapat disimpan karena skema laporan belum menyediakan kolomnya.
                Alasan yang dimasukkan di bawah hanya memenuhi validasi endpoint dan tidak akan tersimpan;
                jangan masukkan informasi sensitif.
            </div>
            <form action="{{ route('admin.reports.close', $report) }}" method="POST" class="mt-4 space-y-3">
                @csrf
                <label for="close-reason" class="block text-sm font-medium text-gray-700">Alasan penutupan (belum tersimpan)</label>
                <textarea id="close-reason" name="reason" rows="3" required minlength="3" maxlength="2000"
                          class="w-full rounded-lg border border-gray-300 p-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('reason') }}</textarea>
                <button type="submit" class="rounded-lg border border-gray-300 bg-white px-5 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Tutup laporan
                </button>
            </form>
        </section>
    @endif
</x-admin-layout>
