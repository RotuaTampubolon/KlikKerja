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
                    <p class="text-sm text-gray-600">Pencari Kerja</p>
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

        <form method="POST" action="{{ route('profile.update') }}" class="space-y-4 rounded-xl bg-white p-6 shadow">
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
            </div>

            <div>
                <label for="display_name" class="block text-sm font-medium">Nama (usaha atau perorangan)</label>
                <input id="display_name" name="display_name" type="text" maxlength="100" required
                    value="{{ old('display_name', $profile->display_name) }}"
                    class="mt-1 w-full rounded-lg border p-2 text-sm">
            </div>

            <div>
                <label for="additional_info" class="block text-sm font-medium">Info tambahan (opsional)</label>
                <textarea id="additional_info" name="additional_info" rows="4" maxlength="500"
                        class="mt-1 w-full rounded-lg border p-2 text-sm">{{ old('additional_info', $profile->additional_info) }}</textarea>
            </div>

            <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white">Simpan</button>
        </form>

        </section>
        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700">Keluar</button>
        </form>
    </main>
</body>
</html>