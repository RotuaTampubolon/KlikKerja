<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pemberi Kerja - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">

    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-6 py-4">
            <a href="/" class="text-2xl font-bold text-green-700">KlikKerja</a>
            <span class="text-sm text-gray-500">Profil Pemberi Kerja</span>
        </div>
    </header>

    <main class="mx-auto max-w-4xl px-6 py-10">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Profil Pemberi Kerja</h1>
            <p class="mt-2 text-gray-600">
                Lengkapi profil Anda agar pencari kerja dapat mengenal Anda.
            </p>
        </div>

        @if (session('status'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-700">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 p-4 text-red-700">
                <p class="font-semibold">Terdapat kesalahan pada formulir:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="mb-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex items-center gap-4">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}"
                         alt="Foto profil"
                         class="h-16 w-16 rounded-full object-cover">
                @else
                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-green-100 text-2xl font-bold text-green-700">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div>
                    <h2 class="text-xl font-semibold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    <span class="mt-1 inline-block rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                        Pemberi Kerja
                    </span>
                </div>
            </div>
        </section>

        <form action="{{ route('profile.update') }}" method="POST"
              class="space-y-6 rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            @csrf
            @method('PUT')

            <section>
                <h2 class="mb-5 text-xl font-semibold text-gray-900">Informasi Profil</h2>

                <div class="space-y-5">
                    <div>
                        <label for="account_type" class="mb-1 block font-medium">
                            Jenis Akun <span class="text-red-600">*</span>
                        </label>
                        <select id="account_type" name="account_type"
                                class="w-full rounded-lg border border-gray-300 px-4 py-3" required>
                            <option value="">-- Pilih Jenis Akun --</option>
                            @foreach ($accountTypes as $type)
                                <option value="{{ $type->value }}"
                                    {{ old('account_type', $profile->account_type?->value) == $type->value ? 'selected' : '' }}>
                                    {{ $type->value === 'individual' ? 'Perorangan' : 'Usaha' }}
                                </option>
                            @endforeach
                        </select>
                        @error('account_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="display_name" class="mb-1 block font-medium">
                            Nama Usaha / Nama Perorangan <span class="text-red-600">*</span>
                        </label>
                        <input type="text" id="display_name" name="display_name"
                               value="{{ old('display_name', $profile->display_name) }}"
                               maxlength="100"
                               placeholder="Contoh: Doy Denggan atau Toko Makmur"
                               class="w-full rounded-lg border border-gray-300 px-4 py-3"
                               required>
                        @error('display_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block font-medium">Wilayah Domisili</label>

                        <div class="mb-3">
                            <label for="province" class="mb-1 block text-sm text-gray-600">Provinsi</label>
                            <select id="province" class="w-full rounded-lg border border-gray-300 px-4 py-3">
                                <option value="">-- Pilih Provinsi --</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="regency" class="mb-1 block text-sm text-gray-600">Kabupaten/Kota</label>
                            <select id="regency" disabled class="w-full rounded-lg border border-gray-300 px-4 py-3">
                                <option value="">-- Pilih Kabupaten/Kota --</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="district" class="mb-1 block text-sm text-gray-600">Kecamatan</label>
                            <select id="district" disabled class="w-full rounded-lg border border-gray-300 px-4 py-3">
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>

                        <div>
                            <label for="village" class="mb-1 block text-sm text-gray-600">Desa/Kelurahan</label>
                            <select id="village" disabled class="w-full rounded-lg border border-gray-300 px-4 py-3">
                                <option value="">-- Pilih Desa/Kelurahan --</option>
                            </select>
                        </div>

                        <input type="hidden" name="region_id" id="region_id"
                               value="{{ old('region_id', $profile->region_id) }}">

                        <p class="mt-2 text-sm text-gray-500">
                            Pilih wilayah sesuai domisili. Wilayah yang terakhir dipilih akan disimpan.
                        </p>

                        <p id="region-error" class="mt-1 hidden text-sm text-red-600"></p>

                        @error('region_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="additional_info" class="mb-1 block font-medium">Info Tambahan</label>
                        <textarea id="additional_info" name="additional_info" rows="4" maxlength="500"
                                  placeholder="Ceritakan sedikit tentang usaha atau diri Anda (opsional)..."
                                  class="w-full rounded-lg border border-gray-300 px-4 py-3">{{ old('additional_info', $profile->additional_info) }}</textarea>
                        <p class="mt-1 text-sm text-gray-500">Maksimal 500 karakter.</p>
                        @error('additional_info')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('job-postings.index') }}"
                   class="rounded-lg border border-gray-300 px-6 py-3 text-center font-semibold text-gray-700 hover:bg-gray-100">
                    Kembali
                </a>
                <button type="submit"
                        class="rounded-lg bg-green-700 px-6 py-3 font-semibold text-white hover:bg-green-800">
                    Simpan Profil
                </button>
            </div>
        </form>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            const province = document.getElementById('province');
            const regency = document.getElementById('regency');
            const district = document.getElementById('district');
            const village = document.getElementById('village');
            const regionId = document.getElementById('region_id');
            const errorBox = document.getElementById('region-error');
            const selects = [province, regency, district, village];

            function resetSelect(select, placeholder) {
                select.innerHTML = '';
                select.add(new Option(placeholder, ''));
                select.disabled = true;
            }

            function populate(select, regions, placeholder) {
                resetSelect(select, placeholder);
                regions.forEach(region => select.add(new Option(region.name, region.id)));
                select.disabled = regions.length === 0;
            }

            async function fetchRegions(parentId = null) {
                const url = parentId ? `/wilayah/${parentId}` : '/wilayah';
                const response = await fetch(url);
                if (!response.ok) throw new Error('Gagal mengambil data wilayah.');
                const result = await response.json();
                return result.data;
            }

            function clearBelow(level) {
                for (let i = level + 1; i < selects.length; i++) {
                    resetSelect(selects[i], selects[i].options[0].text);
                }
            }

            function updateRegion(select) {
                regionId.value = select.value || '';
            }

            function showError(message) {
                errorBox.textContent = message;
                errorBox.classList.remove('hidden');
            }

            function clearError() {
                errorBox.textContent = '';
                errorBox.classList.add('hidden');
            }

            province.addEventListener('change', async () => {
                clearBelow(0);
                updateRegion(province);
                clearError();
                if (!province.value) return;
                try {
                    populate(regency, await fetchRegions(province.value), '-- Pilih Kabupaten/Kota --');
                } catch (error) {
                    showError(error.message);
                }
            });

            regency.addEventListener('change', async () => {
                clearBelow(1);
                updateRegion(regency);
                clearError();
                if (!regency.value) return;
                try {
                    populate(district, await fetchRegions(regency.value), '-- Pilih Kecamatan --');
                } catch (error) {
                    showError(error.message);
                }
            });

            district.addEventListener('change', async () => {
                clearBelow(2);
                updateRegion(district);
                clearError();
                if (!district.value) return;
                try {
                    populate(village, await fetchRegions(district.value), '-- Pilih Desa/Kelurahan --');
                } catch (error) {
                    showError(error.message);
                }
            });

            village.addEventListener('change', () => {
                updateRegion(village);
                clearError();
            });

            try {
                const provinces = await fetchRegions();
                populate(province, provinces, '-- Pilih Provinsi --');

                const savedId = regionId.value;
                if (savedId) {
                    async function findPath(regions, targetId, path = []) {
                        for (const item of regions) {
                            const currentPath = [...path, item];
                            if (String(item.id) === String(targetId)) return currentPath;

                            const children = await fetchRegions(item.id);
                            const result = await findPath(children, targetId, currentPath);
                            if (result) return result;
                        }
                        return null;
                    }

                    const path = await findPath(provinces, savedId);
                    if (path) {
                        province.value = path[0].id;

                        if (path.length > 1) {
                            populate(regency, await fetchRegions(path[0].id), '-- Pilih Kabupaten/Kota --');
                            regency.value = path[1].id;
                        }

                        if (path.length > 2) {
                            populate(district, await fetchRegions(path[1].id), '-- Pilih Kecamatan --');
                            district.value = path[2].id;
                        }

                        if (path.length > 3) {
                            populate(village, await fetchRegions(path[2].id), '-- Pilih Desa/Kelurahan --');
                            village.value = path[3].id;
                        }
                    }
                }
            } catch (error) {
                showError('Data wilayah gagal dimuat. Silakan refresh halaman.');
                console.error(error);
            }
        });
    </script>

</body>
</html>