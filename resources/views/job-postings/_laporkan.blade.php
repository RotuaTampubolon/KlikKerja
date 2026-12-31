{{-- Formulir laporan lowongan, dipakai halaman lowongan dan Detail Lamaran. Butuh $job. --}}
{{-- Terbuka sendiri kalau laporan sebelumnya gagal divalidasi, supaya pesannya terlihat. --}}
<details @if ($errors->hasAny(['reason', 'description'])) open @endif>
    <summary class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-control px-2 text-base font-semibold text-danger hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="flag" />Laporkan lowongan</summary>
    <form action="{{ route('reports.store') }}" method="POST" class="mt-3 max-w-2xl rounded-card bg-surface shadow-soft p-5">
        @csrf
        <input type="hidden" name="job_id" value="{{ $job->id }}">
        <div class="mt-4 grid gap-4">
            <x-ui.select id="reason" name="reason" label="Alasan laporan" required>
                @foreach (\App\Enums\ReportReason::cases() as $reason)
                    <option value="{{ $reason->value }}">{{ $reason->label() }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.textarea
                id="description"
                name="description"
                label="Keterangan tambahan (opsional)"
                rows="3"
                placeholder="Jelaskan alasan laporan jika diperlukan"
            />
            <x-ui.button type="submit" variant="danger" class="w-full sm:w-fit">Kirim laporan</x-ui.button>
        </div>
    </form>
</details>
