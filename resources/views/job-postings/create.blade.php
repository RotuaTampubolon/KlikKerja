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
                    maxlength="255"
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

                <x-pilih-wilayah label="Wilayah Pekerjaan" required />

                <x-ui.textarea
                    id="description"
                    name="description"
                    label="Deskripsi Pekerjaan"
                    :value="old('description')"
                    rows="5"
                    maxlength="5000"
                    placeholder="Jelaskan pekerjaan yang harus dilakukan..."
                    required
                />

                <x-ui.textarea
                    id="requirements"
                    name="requirements"
                    label="Persyaratan Pekerjaan"
                    :value="old('requirements')"
                    rows="4"
                    maxlength="5000"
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
                        max="1000"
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
                        max="1000000000"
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
                    maxlength="1000"
                    placeholder="Alamat atau petunjuk lokasi pekerjaan..."
                    required
                />
            </section>

            <div class="flex flex-col-reverse gap-3 border-t border-line pt-6 sm:flex-row sm:justify-end">
                <x-ui.button href="{{ route('job-postings.index') }}" variant="secondary" class="w-full sm:w-fit">Batal</x-ui.button>
                <x-ui.button type="submit" class="w-full sm:w-fit">Lihat pratinjau</x-ui.button>
            </div>

        </form>

    </main>

    <x-site-footer />

</body>
</html>