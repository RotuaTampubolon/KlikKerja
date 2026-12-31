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

    <main class="mx-auto grid w-full max-w-5xl grid-cols-1 items-start gap-5 px-4 py-6 sm:px-6 sm:py-8 lg:grid-cols-[19rem_minmax(0,1fr)]">
        <x-profil-ringkas :user="$user" peran="Pemberi Kerja" :angka="$angka" tautan="job-postings.index" teks-tautan="Lihat lowongan saya" />

        <div class="grid min-w-0 grid-cols-1 gap-5">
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
                            {{ $type->label() }}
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

                <x-pilih-wilayah label="Wilayah domisili (opsional)" :nilai="$profile->region_id" />

                <x-ui.textarea
                    id="additional_info"
                    name="additional_info"
                    label="Info tambahan (opsional)"
                    hint="Tampil di lowongan Anda. Jangan menulis nomor telepon atau alamat rumah."
                    :value="$profile->additional_info"
                    rows="4"
                    maxlength="500"
                />

                <x-ui.button type="submit" class="w-full sm:w-fit">Simpan</x-ui.button>
            </form>

        </x-ui.card>
        </div>
    </main>

    <x-site-footer />
</body>
</html>
