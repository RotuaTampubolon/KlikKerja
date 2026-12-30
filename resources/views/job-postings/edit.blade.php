<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ubah lowongan - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('job-postings.index') }}" class="inline-flex min-h-11 items-center gap-1 rounded-control pr-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="left" />Lowongan Saya</a>
        <x-ui.page-header
            title="Ubah lowongan"
            description="Perbarui informasi lowongan pekerjaan Anda."
        />

        @if ($errors->any())
            <x-ui.alert variant="danger" title="Periksa kembali data yang dimasukkan.">
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        <form method="POST" action="{{ route('job-postings.update', $jobPosting) }}" class="grid gap-6 rounded-card bg-surface p-5 shadow-soft sm:p-6">
            @csrf
            @method('PUT')

            {{-- Kolom yang terkunci tetap terkirim, tetapi hanya berisi nilai yang tersimpan. --}}
            @if ($terkunci)
                <x-ui.alert variant="info">Kategori, upah, dan satuan upah tidak bisa diubah karena sudah ada pelamar.</x-ui.alert>
            @endif

            <x-ui.input
                id="title"
                name="title"
                type="text"
                label="Judul lowongan"
                :value="$jobPosting->title"
                maxlength="255"
                required
            />

            <x-ui.select id="category_id" name="category_id" label="Kategori" required :class="$terkunci ? '!bg-paper' : ''">
                @foreach ($terkunci ? $categories->where('id', $jobPosting->category_id) : $categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $jobPosting->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </x-ui.select>

            <x-pilih-wilayah label="Wilayah pekerjaan" :nilai="$jobPosting->region_id" required />

            <x-ui.textarea
                id="description"
                name="description"
                label="Deskripsi pekerjaan"
                :value="$jobPosting->description"
                rows="4"
                maxlength="5000"
                required
            />

            <x-ui.textarea
                id="requirements"
                name="requirements"
                label="Persyaratan (opsional)"
                :value="$jobPosting->requirements"
                rows="3"
                maxlength="5000"
            />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.input
                    id="worker_count"
                    name="worker_count"
                    type="number"
                    label="Jumlah pekerja"
                    :value="$jobPosting->worker_count"
                    min="1"
                    max="1000"
                    required
                />
                <x-ui.select id="job_type" name="job_type" label="Jenis pekerjaan" required>
                    @foreach (['harian' => 'Harian', 'paruh_waktu' => 'Paruh waktu', 'penuh_waktu' => 'Penuh waktu', 'kontrak' => 'Kontrak'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('job_type', $jobPosting->job_type->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <x-ui.input
                id="work_date"
                name="work_date"
                type="date"
                label="Tanggal kerja"
                :value="substr((string) $jobPosting->work_date, 0, 10)"
                required
            />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.input
                    id="start_time"
                    name="start_time"
                    type="time"
                    label="Jam mulai"
                    :value="substr((string) $jobPosting->start_time, 0, 5)"
                    required
                />
                <x-ui.input
                    id="end_time"
                    name="end_time"
                    type="time"
                    label="Jam selesai"
                    :value="substr((string) $jobPosting->end_time, 0, 5)"
                    required
                />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.input
                    id="wage"
                    name="wage"
                    type="number"
                    label="Upah (Rp)"
                    :value="(float) $jobPosting->wage"
                    :pakai-isian-lama="! $terkunci"
                    :readonly="$terkunci"
                    :class="$terkunci ? '!bg-paper' : ''"
                    min="1"
                    max="1000000000"
                    required
                />
                <x-ui.select id="wage_unit" name="wage_unit" label="Satuan upah" required :class="$terkunci ? '!bg-paper' : ''">
                    @foreach (['per_jam' => 'Per jam', 'per_hari' => 'Per hari', 'per_pekerjaan' => 'Per pekerjaan', 'per_bulan' => 'Per bulan'] as $value => $label)
                        @continue($terkunci && $value !== $jobPosting->wage_unit->value)
                        <option value="{{ $value }}" @selected(old('wage_unit', $jobPosting->wage_unit->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.select id="payment_method" name="payment_method" label="Metode pembayaran" required>
                    @foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('payment_method', $jobPosting->payment_method->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select id="payment_time" name="payment_time" label="Waktu pembayaran" required>
                    @foreach (['setelah_pekerjaan' => 'Setelah pekerjaan selesai', 'harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('payment_time', $jobPosting->payment_time->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <x-ui.textarea
                id="location_detail"
                name="location_detail"
                label="Detail lokasi"
                :value="$jobPosting->location_detail"
                rows="3"
                maxlength="1000"
                required
            />

            <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
                <x-ui.button type="submit" class="w-full sm:w-fit">Simpan perubahan</x-ui.button>
                <x-ui.button href="{{ route('job-postings.index') }}" variant="secondary" class="w-full sm:w-fit">Batal</x-ui.button>
            </div>
        </form>
    </main>

    <x-site-footer />
</body>
</html>
