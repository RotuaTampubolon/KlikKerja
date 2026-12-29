{{-- Form tindakan moderasi. Dipakai di detail laporan dan detail lowongan. Butuh $job. --}}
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
