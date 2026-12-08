<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">

    {{-- Header --}}
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>

            <span class="text-xs sm:text-sm text-gray-500">
                Area Pemberi Kerja
            </span>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="mx-auto max-w-4xl px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="mb-4 text-xs sm:text-sm text-gray-500">
            <a href="{{ route('job-postings.index') }}" class="hover:text-gray-700">Lowongan Saya</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Buat Lowongan</span>
        </nav>

        {{-- Page Heading --}}
        <div class="mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">
                Buat Lowongan Pekerjaan
            </h1>

            <p class="mt-1.5 text-sm text-gray-600">
                Lengkapi informasi pekerjaan yang ingin Anda tawarkan.
            </p>
        </div>

        {{-- Form --}}
        <form action="{{ route('job-postings.preview') }}" method="POST"
              class="space-y-8 rounded-xl bg-white p-6 shadow sm:p-8">

            @csrf

            {{-- Informasi Umum --}}
            <section>
                <h2 class="mb-5 text-xl font-semibold text-gray-900">
                    Informasi Umum
                </h2>

                <div class="space-y-5">

                    {{-- Judul --}}
                    <div>
                        <label for="title" class="mb-1 block font-medium">
                            Judul Lowongan <span class="text-red-600">*</span>
                        </label>

                        <input type="text" id="title" name="title"
                               value="{{ old('title') }}"
                               placeholder="Contoh: Pekerja Panen Sawit"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3 focus:border-green-600 focus:outline-none"
                               required>

                        @error('title')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label for="category_id" class="mb-1 block font-medium">
                            Kategori Pekerjaan <span class="text-red-600">*</span>
                        </label>

                        <select id="category_id" name="category_id"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                required>
                            <option value="">-- Pilih Kategori --</option>

                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('category_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Wilayah Bertingkat --}}
                    <div>
                        <label class="mb-2 block font-medium">
                            Wilayah Pekerjaan <span class="text-red-600">*</span>
                        </label>

                        {{-- Provinsi --}}
                        <div class="mb-3">
                            <label for="province" class="mb-1 block text-sm text-gray-600">
                                Provinsi
                            </label>

                            <select id="province"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                    required>
                                <option value="">-- Pilih Provinsi --</option>
                            </select>
                        </div>

                        {{-- Kabupaten/Kota --}}
                        <div class="mb-3">
                            <label for="regency" class="mb-1 block text-sm text-gray-600">
                                Kabupaten/Kota
                            </label>

                            <select id="regency"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                    disabled>
                                <option value="">-- Pilih Kabupaten/Kota --</option>
                            </select>
                        </div>

                        {{-- Kecamatan --}}
                        <div class="mb-3">
                            <label for="district" class="mb-1 block text-sm text-gray-600">
                                Kecamatan
                            </label>

                            <select id="district"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                    disabled>
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>

                        {{-- Desa/Kelurahan --}}
                        <div>
                            <label for="village" class="mb-1 block text-sm text-gray-600">
                                Desa/Kelurahan
                            </label>

                            <select id="village"
                                    class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                    disabled>
                                <option value="">-- Pilih Desa/Kelurahan --</option>
                            </select>
                        </div>

                        {{-- ID wilayah yang dikirim ke controller --}}
                        <input type="hidden" id="region_id" name="region_id"
                               value="{{ old('region_id') }}">

                        <p class="mt-2 text-sm text-gray-500">
                            Pilih wilayah secara berurutan. Pilihan wilayah terakhir akan digunakan.
                        </p>

                        @error('region_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p id="region-error" class="mt-1 hidden text-sm text-red-600"></p>
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label for="description" class="mb-1 block font-medium">
                            Deskripsi Pekerjaan <span class="text-red-600">*</span>
                        </label>

                        <textarea id="description" name="description" rows="5"
                                  placeholder="Jelaskan pekerjaan yang harus dilakukan..."
                                  class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                  required>{{ old('description') }}</textarea>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Persyaratan --}}
                    <div>
                        <label for="requirements" class="mb-1 block font-medium">
                            Persyaratan Pekerjaan
                        </label>

                        <textarea id="requirements" name="requirements" rows="4"
                                  placeholder="Tuliskan persyaratan pekerja (opsional)..."
                                  class="w-full rounded-lg border border-gray-300 px-4 py-3">{{ old('requirements') }}</textarea>

                        @error('requirements')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            <hr class="border-gray-200">

            {{-- Jumlah dan Jenis --}}
            <section>
                <h2 class="mb-5 text-xl font-semibold text-gray-900">
                    Jumlah dan Jenis Pekerjaan
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- Jumlah Pekerja --}}
                    <div>
                        <label for="worker_count" class="mb-1 block font-medium">
                            Jumlah Pekerja <span class="text-red-600">*</span>
                        </label>

                        <input type="number" id="worker_count" name="worker_count"
                               value="{{ old('worker_count') }}"
                               min="1" placeholder="Contoh: 5"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3"
                               required>

                        @error('worker_count')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jenis Pekerjaan --}}
                    <div>
                        <label for="job_type" class="mb-1 block font-medium">
                            Jenis Pekerjaan <span class="text-red-600">*</span>
                        </label>

                        <select id="job_type" name="job_type"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="harian" {{ old('job_type') == 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="paruh_waktu" {{ old('job_type') == 'paruh_waktu' ? 'selected' : '' }}>Paruh Waktu</option>
                            <option value="penuh_waktu" {{ old('job_type') == 'penuh_waktu' ? 'selected' : '' }}>Penuh Waktu</option>
                            <option value="kontrak" {{ old('job_type') == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                        </select>

                        @error('job_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            <hr class="border-gray-200">

            {{-- Jadwal --}}
            <section>
                <h2 class="mb-5 text-xl font-semibold text-gray-900">
                    Jadwal Kerja
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                    {{-- Tanggal --}}
                    <div>
                        <label for="work_date" class="mb-1 block font-medium">
                            Tanggal Kerja <span class="text-red-600">*</span>
                        </label>

                        <input type="date" id="work_date" name="work_date"
                               value="{{ old('work_date') }}"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3"
                               required>

                        @error('work_date')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jam Mulai --}}
                    <div>
                        <label for="start_time" class="mb-1 block font-medium">
                            Jam Mulai <span class="text-red-600">*</span>
                        </label>

                        <input type="time" id="start_time" name="start_time"
                               value="{{ old('start_time') }}"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3"
                               required>

                        @error('start_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Jam Selesai --}}
                    <div>
                        <label for="end_time" class="mb-1 block font-medium">
                            Jam Selesai <span class="text-red-600">*</span>
                        </label>

                        <input type="time" id="end_time" name="end_time"
                               value="{{ old('end_time') }}"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3"
                               required>

                        @error('end_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            <hr class="border-gray-200">

            {{-- Pembayaran --}}
            <section>
                <h2 class="mb-5 text-xl font-semibold text-gray-900">
                    Upah dan Pembayaran
                </h2>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                    {{-- Upah --}}
                    <div>
                        <label for="wage" class="mb-1 block font-medium">
                            Besaran Upah (Rp) <span class="text-red-600">*</span>
                        </label>

                        <input type="number" id="wage" name="wage"
                               value="{{ old('wage') }}"
                               min="1" step="0.01"
                               placeholder="Contoh: 150000"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3"
                               required>

                        @error('wage')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Satuan Upah --}}
                    <div>
                        <label for="wage_unit" class="mb-1 block font-medium">
                            Satuan Upah <span class="text-red-600">*</span>
                        </label>

                        <select id="wage_unit" name="wage_unit"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                required>
                            <option value="">-- Pilih Satuan --</option>
                            <option value="per_jam" {{ old('wage_unit') == 'per_jam' ? 'selected' : '' }}>Per Jam</option>
                            <option value="per_hari" {{ old('wage_unit') == 'per_hari' ? 'selected' : '' }}>Per Hari</option>
                            <option value="per_pekerjaan" {{ old('wage_unit') == 'per_pekerjaan' ? 'selected' : '' }}>Per Pekerjaan</option>
                            <option value="per_bulan" {{ old('wage_unit') == 'per_bulan' ? 'selected' : '' }}>Per Bulan</option>
                        </select>

                        @error('wage_unit')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Metode Pembayaran --}}
                    <div>
                        <label for="payment_method" class="mb-1 block font-medium">
                            Metode Pembayaran <span class="text-red-600">*</span>
                        </label>

                        <select id="payment_method" name="payment_method"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                required>
                            <option value="">-- Pilih Metode --</option>
                            <option value="tunai" {{ old('payment_method') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>

                        @error('payment_method')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Waktu Pembayaran --}}
                    <div>
                        <label for="payment_time" class="mb-1 block font-medium">
                            Waktu Pembayaran <span class="text-red-600">*</span>
                        </label>

                        <select id="payment_time" name="payment_time"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3"
                                required>
                            <option value="">-- Pilih Waktu --</option>
                            <option value="setelah_pekerjaan" {{ old('payment_time') == 'setelah_pekerjaan' ? 'selected' : '' }}>Setelah Pekerjaan Selesai</option>
                            <option value="harian" {{ old('payment_time') == 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="mingguan" {{ old('payment_time') == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                            <option value="bulanan" {{ old('payment_time') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        </select>

                        @error('payment_time')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </section>

            <hr class="border-gray-200">

            {{-- Lokasi --}}
            <section>
                <h2 class="mb-5 text-xl font-semibold text-gray-900">
                    Lokasi Pekerjaan
                </h2>

                <div>
                    <label for="location_detail" class="mb-1 block font-medium">
                        Detail Lokasi <span class="text-red-600">*</span>
                    </label>

                    <textarea id="location_detail" name="location_detail" rows="3"
                              placeholder="Alamat atau petunjuk lokasi pekerjaan..."
                              class="w-full rounded-lg border border-gray-300 px-4 py-3"
                              required>{{ old('location_detail') }}</textarea>

                    @error('location_detail')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- Buttons --}}
            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('job-postings.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>

                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                    Lihat Pratinjau
                </button>

            </div>

        </form>

    </main>

    {{-- Script Dropdown Wilayah Bertingkat --}}
    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            const provinceSelect = document.getElementById('province');
            const regencySelect = document.getElementById('regency');
            const districtSelect = document.getElementById('district');
            const villageSelect = document.getElementById('village');
            const regionIdInput = document.getElementById('region_id');
            const regionError = document.getElementById('region-error');

            const selects = [
                provinceSelect,
                regencySelect,
                districtSelect,
                villageSelect
            ];

            function resetSelect(select, placeholder) {
                select.innerHTML = '';
                select.add(new Option(placeholder, ''));
                select.value = '';
                select.disabled = true;
            }

            function populateSelect(select, regions, placeholder) {
                resetSelect(select, placeholder);

                regions.forEach(region => {
                    select.add(new Option(region.name, region.id));
                });

                select.disabled = regions.length === 0;
            }

            async function fetchRegions(parentId = null) {
                const url = parentId
                    ? `/wilayah/${parentId}`
                    : '/wilayah';

                const response = await fetch(url);

                if (!response.ok) {
                    throw new Error('Gagal mengambil data wilayah.');
                }

                const result = await response.json();

                return result.data;
            }

            function clearRegionError() {
                regionError.textContent = '';
                regionError.classList.add('hidden');
            }

            function showRegionError(message) {
                regionError.textContent = message;
                regionError.classList.remove('hidden');
            }

            // Saat pilihan berubah, kosongkan pilihan di tingkat bawah.
            function clearBelow(level) {
                for (let i = level + 1; i < selects.length; i++) {
                    resetSelect(selects[i], selects[i].options[0].text);
                }
            }

            function updateRegionId(select) {
                regionIdInput.value = select.value || '';
            }

            provinceSelect.addEventListener('change', async function () {
                clearBelow(0);
                updateRegionId(provinceSelect);
                clearRegionError();

                if (!provinceSelect.value) {
                    return;
                }

                try {
                    const regions = await fetchRegions(provinceSelect.value);
                    populateSelect(regencySelect, regions, '-- Pilih Kabupaten/Kota --');
                } catch (error) {
                    showRegionError(error.message);
                }
            });

            regencySelect.addEventListener('change', async function () {
                clearBelow(1);
                updateRegionId(regencySelect);
                clearRegionError();

                if (!regencySelect.value) {
                    return;
                }

                try {
                    const regions = await fetchRegions(regencySelect.value);
                    populateSelect(districtSelect, regions, '-- Pilih Kecamatan --');
                } catch (error) {
                    showRegionError(error.message);
                }
            });

            districtSelect.addEventListener('change', async function () {
                clearBelow(2);
                updateRegionId(districtSelect);
                clearRegionError();

                if (!districtSelect.value) {
                    return;
                }

                try {
                    const regions = await fetchRegions(districtSelect.value);
                    populateSelect(villageSelect, regions, '-- Pilih Desa/Kelurahan --');
                } catch (error) {
                    showRegionError(error.message);
                }
            });

            villageSelect.addEventListener('change', function () {
                updateRegionId(villageSelect);
                clearRegionError();
            });

            // Mengambil data provinsi saat halaman dibuka.
            try {
                const provinces = await fetchRegions();
                populateSelect(provinceSelect, provinces, '-- Pilih Provinsi --');

                // Mengembalikan pilihan wilayah jika form sebelumnya gagal validasi.
                const oldRegionId = regionIdInput.value;

                if (oldRegionId) {
                    async function findRegionPath(regions, targetId, path = []) {
                        for (const region of regions) {
                            const currentPath = [...path, region];

                            if (String(region.id) === String(targetId)) {
                                return currentPath;
                            }

                            const children = await fetchRegions(region.id);

                            const result = await findRegionPath(
                                children,
                                targetId,
                                currentPath
                            );

                            if (result) {
                                return result;
                            }
                        }

                        return null;
                    }

                    const path = await findRegionPath(provinces, oldRegionId);

                    if (path) {
                        provinceSelect.value = path[0].id;

                        if (path.length > 1) {
                            const regencies = await fetchRegions(path[0].id);
                            populateSelect(regencySelect, regencies, '-- Pilih Kabupaten/Kota --');
                            regencySelect.value = path[1].id;
                        }

                        if (path.length > 2) {
                            const districts = await fetchRegions(path[1].id);
                            populateSelect(districtSelect, districts, '-- Pilih Kecamatan --');
                            districtSelect.value = path[2].id;
                        }

                        if (path.length > 3) {
                            const villages = await fetchRegions(path[2].id);
                            populateSelect(villageSelect, villages, '-- Pilih Desa/Kelurahan --');
                            villageSelect.value = path[3].id;
                        }
                    }
                }
            } catch (error) {
                showRegionError('Data wilayah gagal dimuat. Silakan refresh halaman.');
                console.error(error);
            }
        });
    </script>

</body>
</html>