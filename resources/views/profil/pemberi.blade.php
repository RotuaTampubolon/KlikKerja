<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 p-4">
    <main class="mx-auto w-full max-w-2xl space-y-6">

        {{-- Identitas: nama dan foto berasal dari tabel users --}}
        <section class="rounded-xl bg-white p-6 shadow">
            <div class="flex items-center gap-4">
                @if ($user->avatar_url)
                    {{-- no-referrer: foto Google kadang gagal dimuat tanpa ini --}}
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-16 w-16 rounded-full object-cover" referrerpolicy="no-referrer">
                @endif
                <div>
                    <h1 class="text-xl font-bold">{{ $user->name }}</h1>
                    <p class="text-sm text-gray-600">Pemberi Kerja</p>
                    <div class="mt-1">
                        <x-verification-badge :status="$user->verification_status" />
                    </div>
                </div>
            </div>
        </section>

        {{-- Ringkasan --}}
        <section class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-lg font-semibold">Ringkasan</h2>

            @if (session('status'))
                <p class="mt-2 text-sm text-green-700">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="account_type" class="block text-sm font-medium">Jenis akun</label>
                <select id="account_type" name="account_type" class="mt-1 w-full rounded-lg border p-2 text-sm" required>
                    <option value="">Pilih jenis akun</option>
                    @foreach ($accountTypes as $type)
                        {{-- headline(): "individual" menjadi "Individual". Ganti dengan label() kalau enum Anda punya. --}}
                        <option value="{{ $type->value }}" @selected(old('account_type', $profile->account_type?->value) === $type->value)>
                            {{ str($type->value)->headline() }}
                        </option>
                    @endforeach
                </select>
                @error('account_type')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="display_name" class="block text-sm font-medium">Nama (usaha atau perorangan)</label>
                <input id="display_name" name="display_name" type="text" maxlength="100" required
                    value="{{ old('display_name', $profile->display_name) }}"
                    class="mt-1 w-full rounded-lg border p-2 text-sm">
                @error('display_name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium">Wilayah domisili (opsional)</label>

                <div>
                    <label for="province" class="block text-xs text-gray-600">Provinsi</label>
                    <select id="province" class="mt-1 w-full rounded-lg border p-2 text-sm">
                        <option value="">-- Pilih Provinsi --</option>
                    </select>
                </div>

                <div>
                    <label for="regency" class="block text-xs text-gray-600">Kabupaten/Kota</label>
                    <select id="regency" disabled class="mt-1 w-full rounded-lg border p-2 text-sm">
                        <option value="">-- Pilih Kabupaten/Kota --</option>
                    </select>
                </div>

                <div>
                    <label for="district" class="block text-xs text-gray-600">Kecamatan</label>
                    <select id="district" disabled class="mt-1 w-full rounded-lg border p-2 text-sm">
                        <option value="">-- Pilih Kecamatan --</option>
                    </select>
                </div>

                <div>
                    <label for="village" class="block text-xs text-gray-600">Desa/Kelurahan</label>
                    <select id="village" disabled class="mt-1 w-full rounded-lg border p-2 text-sm">
                        <option value="">-- Pilih Desa/Kelurahan --</option>
                    </select>
                </div>

                <input type="hidden" name="region_id" id="region_id"
                       value="{{ old('region_id', $profile->region_id) }}">

                <p class="text-xs text-gray-500">
                    Pilih wilayah secara berurutan. Wilayah terakhir yang dipilih akan disimpan.
                </p>

                <p id="region-error" class="hidden text-xs text-red-600"></p>

                @error('region_id')
                    <p class="text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="additional_info" class="block text-sm font-medium">Info tambahan (opsional)</label>
                <textarea id="additional_info" name="additional_info" rows="4" maxlength="500"
                        class="mt-1 w-full rounded-lg border p-2 text-sm">{{ old('additional_info', $profile->additional_info) }}</textarea>
                @error('additional_info')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white">Simpan</button>
        </form>

        </section>
        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700">Keluar</button>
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
