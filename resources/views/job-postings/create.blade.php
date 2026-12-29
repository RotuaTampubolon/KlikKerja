<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Lowongan - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-5xl px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Buat Lowongan Pekerjaan"
            description="Lengkapi informasi pekerjaan yang ingin Anda tawarkan."
        />

        <form action="{{ route('job-postings.preview') }}" method="POST"
              class="mt-6 grid gap-8 rounded-card bg-surface p-5 shadow-soft sm:p-6">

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
                    <option value="">Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </x-ui.select>

                <fieldset class="grid gap-3">
                    <legend class="text-base font-medium">Wilayah Pekerjaan</legend>
                    <x-ui.select id="province" label="Provinsi" required>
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

                    <input type="hidden" id="region_id" name="region_id" value="{{ old('region_id') }}"
                           data-jalur="@json(\App\Models\Region::jalur(old('region_id')))">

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
                        <option value="">Pilih jenis</option>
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
                        <option value="">Pilih satuan</option>
                        <option value="per_jam" {{ old('wage_unit') == 'per_jam' ? 'selected' : '' }}>Per Jam</option>
                        <option value="per_hari" {{ old('wage_unit') == 'per_hari' ? 'selected' : '' }}>Per Hari</option>
                        <option value="per_pekerjaan" {{ old('wage_unit') == 'per_pekerjaan' ? 'selected' : '' }}>Per Pekerjaan</option>
                        <option value="per_bulan" {{ old('wage_unit') == 'per_bulan' ? 'selected' : '' }}>Per Bulan</option>
                    </x-ui.select>

                    <x-ui.select id="payment_method" name="payment_method" label="Metode Pembayaran" required>
                        <option value="">Pilih metode</option>
                        <option value="tunai" {{ old('payment_method') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                        <option value="transfer" {{ old('payment_method') == 'transfer' ? 'selected' : '' }}>Transfer</option>
                    </x-ui.select>

                    <x-ui.select id="payment_time" name="payment_time" label="Waktu Pembayaran" required>
                        <option value="">Pilih waktu</option>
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