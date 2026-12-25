<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto w-full max-w-3xl space-y-5 px-4 py-6 sm:px-6 sm:py-8">

        <x-ui.card>
            <div class="flex items-center gap-4">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-16 w-16 shrink-0 rounded-full object-cover" referrerpolicy="no-referrer">
                @endif
                <div class="min-w-0">
                    <h1 class="text-2xl font-semibold tracking-tight">{{ $user->name }}</h1>
                    <p class="mt-1 text-base text-muted">Pemberi Kerja</p>
                    <div class="mt-2">
                        <x-verification-badge :status="$user->verification_status" />
                    </div>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-xl font-semibold">Ringkasan</h2>

            @if (session('status'))
                <x-ui.alert class="mt-4" variant="success">{{ session('status') }}</x-ui.alert>
            @endif

            @if ($errors->any())
                <x-ui.alert class="mt-4" variant="danger">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-ui.alert>
            @endif

        <form method="POST" action="{{ route('profile.update') }}" class="mt-5 grid gap-5">
            @csrf
            @method('PUT')

                <x-ui.select id="account_type" name="account_type" label="Jenis akun" required>
                    <option value="">Pilih jenis akun</option>
                    @foreach ($accountTypes as $type)
                        <option value="{{ $type->value }}" @selected(old('account_type', $profile->account_type?->value) === $type->value)>
                            {{ str($type->value)->headline() }}
                        </option>
                    @endforeach
                </x-ui.select>

                <x-ui.input
                    id="display_name"
                    name="display_name"
                    type="text"
                    label="Nama (usaha atau perorangan)"
                    :value="$profile->display_name"
                    maxlength="100"
                    required
                />

                <div class="grid gap-3">
                    <p class="text-base font-medium">Wilayah domisili (opsional)</p>

                    <x-ui.select id="province" label="Provinsi">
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

                    <input type="hidden" name="region_id" id="region_id"
                           value="{{ old('region_id', $profile->region_id) }}">

                    <p class="text-sm leading-6 text-muted">
                        Pilih wilayah secara berurutan. Wilayah terakhir yang dipilih akan disimpan.
                    </p>

                    <p id="region-error" class="hidden text-sm text-danger" role="alert"></p>

                    @error('region_id')
                        <p class="text-sm text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <x-ui.textarea
                    id="additional_info"
                    name="additional_info"
                    label="Info tambahan (opsional)"
                    :value="$profile->additional_info"
                    rows="4"
                    maxlength="500"
                />

                <x-ui.button type="submit" class="w-full sm:w-fit">Simpan</x-ui.button>
            </form>

        </x-ui.card>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="min-h-11 rounded-control px-3 text-sm font-medium text-muted underline underline-offset-2 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Keluar</button>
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
