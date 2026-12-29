<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Lowongan - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-4xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Edit Lowongan"
            description="Perbarui informasi lowongan pekerjaan Anda."
        >
            <a href="{{ route('job-postings.index') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">&larr; Kembali ke Lowongan Saya</a>
        </x-ui.page-header>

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

            <x-ui.input
                id="title"
                name="title"
                type="text"
                label="Judul Lowongan"
                :value="$jobPosting->title"
                maxlength="255"
                required
            />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.select id="category_id" name="category_id" label="Kategori" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $jobPosting->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </x-ui.select>

                <x-ui.select id="region_id" name="region_id" label="Wilayah" required>
                    {{-- Kecamatan/kelurahan yang sudah tersimpan tetap ada; pilihan lainnya sampai kabupaten/kota. --}}
                    @if (in_array($jobPosting->region?->type, [\App\Enums\RegionType::District, \App\Enums\RegionType::Village], true))
                        <option value="{{ $jobPosting->region_id }}" @selected(old('region_id', $jobPosting->region_id) == $jobPosting->region_id)>{{ $jobPosting->region->name }}</option>
                    @endif
                    @foreach ($provinces as $province)
                        <optgroup label="{{ $province->name }}">
                            <option value="{{ $province->id }}" @selected(old('region_id', $jobPosting->region_id) == $province->id)>{{ $province->name }}</option>
                            @foreach ($province->children as $region)
                                <option value="{{ $region->id }}" @selected(old('region_id', $jobPosting->region_id) == $region->id)>{{ $region->name }}</option>
                            @endforeach
                        </optgroup>
                    @endforeach
                </x-ui.select>
            </div>

            <x-ui.textarea
                id="description"
                name="description"
                label="Deskripsi Pekerjaan"
                :value="$jobPosting->description"
                rows="4"
                required
            />

            <x-ui.textarea
                id="requirements"
                name="requirements"
                label="Persyaratan (Opsional)"
                :value="$jobPosting->requirements"
                rows="3"
            />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.input
                    id="worker_count"
                    name="worker_count"
                    type="number"
                    label="Jumlah Pekerja"
                    :value="$jobPosting->worker_count"
                    min="1"
                    required
                />
                <x-ui.select id="job_type" name="job_type" label="Jenis Pekerjaan" required>
                    @foreach (['harian' => 'Harian', 'paruh_waktu' => 'Paruh Waktu', 'penuh_waktu' => 'Penuh Waktu', 'kontrak' => 'Kontrak'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('job_type', $jobPosting->job_type->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <x-ui.input
                id="work_date"
                name="work_date"
                type="date"
                label="Tanggal Kerja"
                :value="substr((string) $jobPosting->work_date, 0, 10)"
                required
            />

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.input
                    id="start_time"
                    name="start_time"
                    type="time"
                    label="Jam Mulai"
                    :value="substr((string) $jobPosting->start_time, 0, 5)"
                    required
                />
                <x-ui.input
                    id="end_time"
                    name="end_time"
                    type="time"
                    label="Jam Selesai"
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
                    :value="$jobPosting->wage"
                    min="1"
                    required
                />
                <x-ui.select id="wage_unit" name="wage_unit" label="Satuan Upah" required>
                    @foreach (['per_jam' => 'Per Jam', 'per_hari' => 'Per Hari', 'per_pekerjaan' => 'Per Pekerjaan', 'per_bulan' => 'Per Bulan'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('wage_unit', $jobPosting->wage_unit->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <x-ui.select id="payment_method" name="payment_method" label="Metode Pembayaran" required>
                    @foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('payment_method', $jobPosting->payment_method->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
                <x-ui.select id="payment_time" name="payment_time" label="Waktu Pembayaran" required>
                    @foreach (['setelah_pekerjaan' => 'Setelah Pekerjaan', 'harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('payment_time', $jobPosting->payment_time->value) === $value)>{{ $label }}</option>
                    @endforeach
                </x-ui.select>
            </div>

            <x-ui.input
                id="location_detail"
                name="location_detail"
                type="text"
                label="Detail Lokasi"
                :value="$jobPosting->location_detail"
                required
            />

            <div class="flex flex-col-reverse gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
                <x-ui.button type="submit" class="w-full sm:w-fit">Simpan Perubahan</x-ui.button>
                <x-ui.button href="{{ route('job-postings.index') }}" variant="secondary" class="w-full sm:w-fit">Batal</x-ui.button>
            </div>
        </form>
    </main>

    <x-site-footer />
</body>
</html>
