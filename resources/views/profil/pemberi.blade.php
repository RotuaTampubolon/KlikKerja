<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-3xl space-y-5 px-4 py-6 sm:px-6 sm:py-8">

        <x-ui.card>
            <div class="flex items-center gap-4">
                <x-avatar :user="$user" class="size-16 text-2xl" />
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
            <h2 class="text-xl font-semibold">Profil pemberi kerja</h2>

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
                        <option value="">Pilih provinsi</option>
                    </x-ui.select>

                    <x-ui.select id="regency" label="Kabupaten/Kota" disabled>
                        <option value="">Pilih kabupaten/kota</option>
                    </x-ui.select>

                    <x-ui.select id="district" label="Kecamatan" disabled>
                        <option value="">Pilih kecamatan</option>
                    </x-ui.select>

                    <x-ui.select id="village" label="Desa/Kelurahan" disabled>
                        <option value="">Pilih desa/kelurahan</option>
                    </x-ui.select>

                    <input type="hidden" name="region_id" id="region_id"
                           value="{{ old('region_id', $profile->region_id) }}"
                           data-jalur="@json(\App\Models\Region::jalur(old('region_id', $profile->region_id)))">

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
    </main>

    <x-site-footer />

    {{-- Pilihan wilayah bertingkat. Kecamatan dan desa hanya tampil kalau datanya ada. --}}
    <script>
        document.addEventListener('DOMContentLoaded', async function () {
            const selects = ['province', 'regency', 'district', 'village'].map(id => document.getElementById(id));
            const placeholders = selects.map(select => select.options[0].text);
            const regionId = document.getElementById('region_id');
            const errorBox = document.getElementById('region-error');

            function isi(level, regions) {
                const select = selects[level];
                select.replaceChildren(new Option(placeholders[level], ''), ...regions.map(region => new Option(region.name, region.id)));
                select.disabled = regions.length === 0;
                select.parentElement.hidden = level > 1 && regions.length === 0;
            }

            async function ambil(parentId = '') {
                const response = await fetch(`/wilayah/${parentId}`.replace(/\/$/, ''));
                if (!response.ok) throw new Error('Gagal mengambil data wilayah.');
                return (await response.json()).data;
            }

            function kosongkanDiBawah(level) {
                for (let i = level + 1; i < selects.length; i++) isi(i, []);
            }

            function tampilkanGalat(pesan) {
                errorBox.textContent = pesan;
                errorBox.classList.toggle('hidden', pesan === '');
            }

            async function pilih(level, id) {
                selects[level].value = id;
                kosongkanDiBawah(level);
                if (!id || level === selects.length - 1) return;

                const regions = await ambil(id);
                // Pilihan sudah diganti selagi menunggu: abaikan jawaban yang terlambat.
                if (selects[level].value === String(id)) isi(level + 1, regions);
            }

            selects.forEach((select, level) => select.addEventListener('change', async () => {
                // Kalau tingkat ini dikosongkan, yang dipakai adalah pilihan di atasnya.
                regionId.value = select.value || (level > 0 ? selects[level - 1].value : '');
                tampilkanGalat('');
                try {
                    await pilih(level, select.value);
                } catch (error) {
                    tampilkanGalat(error.message);
                }
            }));

            kosongkanDiBawah(0);

            try {
                isi(0, await ambil());
                // Menampilkan lagi pilihan yang tersimpan atau yang diisi sebelum formulir ditolak.
                for (const [level, id] of JSON.parse(regionId.dataset.jalur).entries()) await pilih(level, id);
            } catch (error) {
                tampilkanGalat('Data wilayah gagal dimuat. Muat ulang halaman ini.');
                console.error(error);
            }
        });
    </script>
</body>
</html>
