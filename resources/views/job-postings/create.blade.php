<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">

    <header class="border-b border-line bg-surface">
        <div class="mx-auto flex max-w-5xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6">
            <a href="/" class="flex min-h-11 items-center rounded-control px-2 text-lg font-semibold text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                KlikKerja
            </a>

            <span class="flex min-h-11 items-center text-sm text-muted">
                Area Pemberi Kerja
            </span>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Buat Lowongan Pekerjaan"
            description="Lengkapi informasi pekerjaan yang ingin Anda tawarkan."
        />

        <form action="{{ route('job-postings.preview') }}" method="POST"
              class="mt-6 grid gap-8 rounded-card border border-line bg-surface p-5 shadow-soft sm:p-6">

            @csrf

            <section class="grid gap-5">
                <h2 class="border-b border-line pb-3 text-xl font-semibold">Informasi Umum</h2>

                <x-ui.input
                    id="title"
                    name="title"
                    type="text"
                    label="Judul Lowongan"
                    :value="old('title')"
                    placeholder="Contoh: Pekerja Panen Sawit"
                    required
                />

                <x-ui.select id="category_id" name="category_id" label="Kategori Pekerjaan" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </x-ui.select>

                <fieldset class="grid gap-3">
                    <legend class="text-base font-medium">Wilayah Pekerjaan</legend>
                    <x-ui.select id="province" label="Provinsi" required>
                        <option value="">-- Pilih Provinsi --</option>
                    </x-ui.select>

                    <x-ui.select id="regency" label="Kabupaten/Kota" disabled>
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                    </x-ui.select>

                    <x-ui.select id="district" label="Kecamatan" disabled>
                        <option value="">-- Pilih Kecamatan --</option>
                    </x-ui.select>

                    <x-ui.select id="village" label="Desa/Kelurahan" disabled>
                        <option value="">-- Pilih Desa/Kelurahan --</option>
                    </x-ui.select>

                    <input type="hidden" id="region_id" name="region_id" value="{{ old('region_id') }}">

                    <p class="text-sm leading-6 text-muted">
                        Pilih wilayah secara berurutan. Pilihan wilayah terakhir akan digunakan.
                    </p>

                    @error('region_id')
                        <p class="text-sm font-medium text-danger">{{ $message }}</p>
                    @enderror

                    <p id="region-error" class="hidden text-sm font-medium text-danger" role="alert"></p>
                </fieldset>

                <x-ui.textarea
                    id="description"
                    name="description"
                    label="Deskripsi Pekerjaan"
                    :value="old('description')"
                    rows="5"
                    placeholder="Jelaskan pekerjaan yang harus dilakukan..."
                    required
                />

                <x-ui.textarea
                    id="requirements"
                    name="requirements"
                    label="Persyaratan Pekerjaan"
                    :value="old('requirements')"
                    rows="4"
                    placeholder="Tuliskan persyaratan pekerja (opsional)..."
                />
            </section>

            <section class="grid gap-5 border-t border-line pt-6">
                <h2 class="text-xl font-semibold">Jumlah dan Jenis Pekerjaan</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        id="worker_count"
                        name="worker_count"
                        type="number"
                        label="Jumlah Pekerja"
                        :value="old('worker_count')"
                        min="1"
                        placeholder="Contoh: 5"
                        required
                    />
                    <x-ui.select id="job_type" name="job_type" label="Jenis Pekerjaan" required>
                        <option value="">-- Pilih Jenis --</option>
                        <option value="harian" {{ old('job_type') == 'harian' ? 'selected' : '' }}>Harian</option>
                        <option value="paruh_waktu" {{ old('job_type') == 'paruh_waktu' ? 'selected' : '' }}>Paruh Waktu</option>
                        <option value="penuh_waktu" {{ old('job_type') == 'penuh_waktu' ? 'selected' : '' }}>Penuh Waktu</option>
                        <option value="kontrak" {{ old('job_type') == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                    </x-ui.select>
                </div>
            </section>

            <section class="grid gap-5 border-t border-line pt-6">
                <h2 class="text-xl font-semibold">Jadwal Kerja</h2>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <x-ui.input id="work_date" name="work_date" type="date" label="Tanggal Kerja" :value="old('work_date')" required />
                    <x-ui.input id="start_time" name="start_time" type="time" label="Jam Mulai" :value="old('start_time')" required />
                    <x-ui.input id="end_time" name="end_time" type="time" label="Jam Selesai" :value="old('end_time')" required />
                </div>
            </section>

            <section class="grid gap-5 border-t border-line pt-6">
                <h2 class="text-xl font-semibold">Upah dan Pembayaran</h2>
                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.input
                        id="wage"
                        name="wage"
                        type="number"
                        label="Besaran Upah (Rp)"
                        :value="old('wage')"
                        min="1"
                        step="0.01"
                        placeholder="Contoh: 150000"
                        required
                    />

                    <x-ui.select id="wage_unit" name="wage_unit" label="Satuan Upah" required>
                        <option value="">-- Pilih Satuan --</option>
                        <option value="per_jam" {{ old('wage_unit') == 'per_jam' ? 'selected' : '' }}>Per Jam</option>
                        <option value="per_hari" {{ old('wage_unit') == 'per_hari' ? 'selected' : '' }}>Per Hari</option>
                        <option value="per_pekerjaan" {{ old('wage_unit') == 'per_pekerjaan' ? 'selected' : '' }}>Per Pekerjaan</option>
                        <option value="per_bulan" {{ old('wage_unit') == 'per_bulan' ? 'selected' : '' }}>Per Bulan</option>
                    </x-ui.select>

                    <x-ui.select id="payment_method" name="payment_method" label="Metode Pembayaran" required>
                        <option value="">-- Pilih Metode --</option>
                        <option value="tunai" {{ old('payment_method') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </x-ui.select>

                    <x-ui.select id="payment_time" name="payment_time" label="Waktu Pembayaran" required>
                        <option value="">-- Pilih Waktu --</option>
                        <option value="setelah_pekerjaan" {{ old('payment_time') == 'setelah_pekerjaan' ? 'selected' : '' }}>Setelah Pekerjaan Selesai</option>
                        <option value="harian" {{ old('payment_time') == 'harian' ? 'selected' : '' }}>Harian</option>
                        <option value="mingguan" {{ old('payment_time') == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                        <option value="bulanan" {{ old('payment_time') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    </x-ui.select>
                </div>
            </section>

            <section class="grid gap-5 border-t border-line pt-6">
                <h2 class="text-xl font-semibold">Lokasi Pekerjaan</h2>
                <x-ui.textarea
                    id="location_detail"
                    name="location_detail"
                    label="Detail Lokasi"
                    :value="old('location_detail')"
                    rows="3"
                    placeholder="Alamat atau petunjuk lokasi pekerjaan..."
                    required
                />
            </section>

            <div class="flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:justify-end">
                <x-ui.button href="{{ route('job-postings.index') }}" variant="secondary" class="w-full sm:w-fit">Batal</x-ui.button>
                <x-ui.button type="submit" class="w-full sm:w-fit">Simpan Lowongan</x-ui.button>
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