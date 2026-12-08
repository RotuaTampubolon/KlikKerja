<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('settings.show') }}"
                   class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Pengaturan Akun
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Profil Pemberi Kerja</span>
        </nav>

        {{-- Identitas: nama dan foto berasal dari tabel users --}}
        <section class="rounded-xl bg-white p-6 shadow">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                @if ($user->avatar_url)
                    {{-- no-referrer: foto Google kadang gagal dimuat tanpa ini --}}
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-16 w-16 shrink-0 rounded-full border border-gray-200 object-cover" referrerpolicy="no-referrer">
                @endif
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl font-bold text-gray-900">{{ $user->name }}</h1>
                        <x-verification-badge :status="$user->verification_status" />
                    </div>
                    <p class="mt-1 text-sm text-gray-600">Pemberi Kerja</p>
                </div>
            </div>
        </section>

        {{-- Ringkasan / Informasi Pemberi Kerja --}}
        <section class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-lg font-semibold text-gray-900">Informasi Pemberi Kerja</h2>
            <p class="mt-1 text-sm text-gray-600">Lengkapi informasi usaha atau perorangan agar pencari kerja lebih mudah mengenali Anda.</p>

            @if (session('status'))
                <div class="mt-4 flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                    <svg class="h-5 w-5 shrink-0 text-green-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="account_type" class="block text-sm font-medium text-gray-800">Jenis akun</label>
                    <select id="account_type" name="account_type"
                            class="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                            required>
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
                    <label for="display_name" class="block text-sm font-medium text-gray-800">Nama (usaha atau perorangan)</label>
                    <input id="display_name" name="display_name" type="text" maxlength="100" required
                           value="{{ old('display_name', $profile->display_name) }}"
                           class="mt-1.5 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    @error('display_name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-3 rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <label class="block text-sm font-medium text-gray-800">Wilayah domisili (opsional)</label>

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="province" class="block text-xs font-medium text-gray-600">Provinsi</label>
                            <select id="province" class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">-- Pilih Provinsi --</option>
                            </select>
                        </div>

                        <div>
                            <label for="regency" class="block text-xs font-medium text-gray-600">Kabupaten/Kota</label>
                            <select id="regency" disabled class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 disabled:bg-gray-100 disabled:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">-- Pilih Kabupaten/Kota --</option>
                            </select>
                        </div>

                        <div>
                            <label for="district" class="block text-xs font-medium text-gray-600">Kecamatan</label>
                            <select id="district" disabled class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 disabled:bg-gray-100 disabled:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">-- Pilih Kecamatan --</option>
                            </select>
                        </div>

                        <div>
                            <label for="village" class="block text-xs font-medium text-gray-600">Desa/Kelurahan</label>
                            <select id="village" disabled class="mt-1 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 disabled:bg-gray-100 disabled:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                                <option value="">-- Pilih Desa/Kelurahan --</option>
                            </select>
                        </div>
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
                    <label for="additional_info" class="block text-sm font-medium text-gray-800">Info tambahan (opsional)</label>
                    <textarea id="additional_info" name="additional_info" rows="4" maxlength="500"
                              class="mt-1.5 w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('additional_info', $profile->additional_info) }}</textarea>
                    @error('additional_info')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Simpan Profil
                    </button>
                </div>
            </form>
        </section>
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
