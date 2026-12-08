
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto max-w-4xl px-6 py-4">
            <a href="{{ route('job-postings.index') }}" class="text-2xl font-bold text-green-700">KlikKerja</a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-6 py-10">
        <div class="mb-6">
            <a href="{{ route('job-postings.index') }}" class="text-sm text-green-700 hover:underline">&larr; Kembali ke Lowongan Saya</a>
            <h1 class="mt-3 text-3xl font-bold text-gray-900">Edit Lowongan</h1>
            <p class="mt-2 text-gray-600">Perbarui informasi lowongan pekerjaan Anda.</p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('job-postings.update', $jobPosting) }}" class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="mb-1 block font-medium">Judul Lowongan</label>
                <input id="title" name="title" value="{{ old('title', $jobPosting->title) }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2">
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="mb-1 block font-medium">Kategori</label>
                    <select id="category_id" name="category_id" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $jobPosting->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="region_id" class="mb-1 block font-medium">Wilayah</label>
                    <select id="region_id" name="region_id" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        @foreach ($regions as $region)
                            <option value="{{ $region->id }}" @selected(old('region_id', $jobPosting->region_id) == $region->id)>{{ $region->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="description" class="mb-1 block font-medium">Deskripsi Pekerjaan</label>
                <textarea id="description" name="description" rows="4" required class="w-full rounded-lg border border-gray-300 px-4 py-2">{{ old('description', $jobPosting->description) }}</textarea>
            </div>

            <div>
                <label for="requirements" class="mb-1 block font-medium">Persyaratan (Opsional)</label>
                <textarea id="requirements" name="requirements" rows="3" class="w-full rounded-lg border border-gray-300 px-4 py-2">{{ old('requirements', $jobPosting->requirements) }}</textarea>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="worker_count" class="mb-1 block font-medium">Jumlah Pekerja</label>
                    <input id="worker_count" type="number" min="1" name="worker_count" value="{{ old('worker_count', $jobPosting->worker_count) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                </div>

                <div>
                    <label for="job_type" class="mb-1 block font-medium">Jenis Pekerjaan</label>
                    <select id="job_type" name="job_type" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        @foreach (['harian' => 'Harian', 'paruh_waktu' => 'Paruh Waktu', 'penuh_waktu' => 'Penuh Waktu', 'kontrak' => 'Kontrak'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('job_type', $jobPosting->job_type->value) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="work_date" class="mb-1 block font-medium">Tanggal Kerja</label>
                <input id="work_date" type="date" name="work_date" value="{{ old('work_date', substr((string) $jobPosting->work_date, 0, 10)) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="start_time" class="mb-1 block font-medium">Jam Mulai</label>
                    <input id="start_time" type="time" name="start_time" value="{{ old('start_time', substr((string) $jobPosting->start_time, 0, 5)) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                </div>

                <div>
                    <label for="end_time" class="mb-1 block font-medium">Jam Selesai</label>
                    <input id="end_time" type="time" name="end_time" value="{{ old('end_time', substr((string) $jobPosting->end_time, 0, 5)) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="wage" class="mb-1 block font-medium">Upah (Rp)</label>
                    <input id="wage" type="number" min="1" name="wage" value="{{ old('wage', $jobPosting->wage) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                </div>

                <div>
                    <label for="wage_unit" class="mb-1 block font-medium">Satuan Upah</label>
                    <select id="wage_unit" name="wage_unit" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        @foreach (['per_jam' => 'Per Jam', 'per_hari' => 'Per Hari', 'per_pekerjaan' => 'Per Pekerjaan', 'per_bulan' => 'Per Bulan'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('wage_unit', $jobPosting->wage_unit->value) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="payment_method" class="mb-1 block font-medium">Metode Pembayaran</label>
                    <select id="payment_method" name="payment_method" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        @foreach (['tunai' => 'Tunai', 'transfer' => 'Transfer'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_method', $jobPosting->payment_method->value) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="payment_time" class="mb-1 block font-medium">Waktu Pembayaran</label>
                    <select id="payment_time" name="payment_time" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
                        @foreach (['setelah_pekerjaan' => 'Setelah Pekerjaan', 'harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('payment_time', $jobPosting->payment_time->value) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div>
                <label for="location_detail" class="mb-1 block font-medium">Detail Lokasi</label>
                <input id="location_detail" name="location_detail" value="{{ old('location_detail', $jobPosting->location_detail) }}" required class="w-full rounded-lg border border-gray-300 px-4 py-2">
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="rounded-lg bg-green-700 px-5 py-3 font-semibold text-white hover:bg-green-800">Simpan Perubahan</button>
                <a href="{{ route('job-postings.index') }}" class="rounded-lg border border-gray-300 px-5 py-3 font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
            </div>
        </form>
    </main>
</body>
</html>
