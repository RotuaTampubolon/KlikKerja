{{-- Pilihan wilayah bertingkat untuk formulir. Kecamatan dan desa hanya tampil kalau datanya ada. Satu per halaman. --}}
@props(['label', 'nilai' => null, 'required' => false])

@php($terpilih = old('region_id', $nilai))

<fieldset class="grid gap-3">
    <legend class="mb-3 text-base font-medium">{{ $label }}</legend>

    <x-ui.select id="province" label="Provinsi" :required="$required">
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

    <input type="hidden" id="region_id" name="region_id" value="{{ $terpilih }}"
           data-jalur="@json(\App\Models\Region::jalur($terpilih))">

    <p class="text-sm leading-6 text-muted">Pilih secara berurutan. Wilayah terakhir yang dipilih akan disimpan.</p>

    @error('region_id')
        <p class="text-sm font-medium text-danger">{{ $message }}</p>
    @enderror

    <p id="region-error" class="hidden text-sm font-medium text-danger" role="alert"></p>
</fieldset>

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
