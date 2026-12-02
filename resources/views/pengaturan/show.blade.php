<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Akun - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50">
    <main class="mx-auto max-w-2xl space-y-6 p-4">
        @if (session('status'))
            <p class="rounded-lg bg-green-100 p-3 text-sm text-green-800">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <ul class="list-disc rounded-lg bg-red-100 p-3 pl-8 text-sm text-red-800">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif

        <section class="rounded-xl bg-white p-6 shadow">
            <h1 class="text-xl font-bold">Pengaturan Akun</h1>

            <div class="mt-4 flex items-center gap-4">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-16 w-16 rounded-full object-cover" referrerpolicy="no-referrer">
                @endif
                <div class="text-sm">
                    <p class="text-gray-600">{{ $user->email }}</p>
                    <p class="text-xs text-gray-500">Email dan foto mengikuti akun Google Anda.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('settings.update') }}" class="mt-4 space-y-3">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="block text-sm font-medium">Nama</label>
                    <input id="name" name="name" type="text" maxlength="100" required
                           value="{{ old('name', $user->name) }}"
                           class="mt-1 w-full rounded-lg border p-2 text-sm">
                </div>
                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm text-white">Simpan</button>
            </form>
        </section>

        <section class="rounded-xl border border-red-200 bg-white p-6 shadow">
            <h2 class="text-lg font-semibold text-red-700">Hapus akun</h2>

            @if ($user->deletion_requested_at)
                <p class="mt-2 text-sm text-gray-700">
                    Penghapusan diajukan pada
                    {{ $user->deletion_requested_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB.
                </p>
            @else
                <p class="mt-2 text-sm text-gray-700">
                    Mengajukan penghapusan akun tidak langsung menghapus data. Ketik <strong>HAPUS</strong> untuk melanjutkan.
                </p>
                <form method="POST" action="{{ route('settings.delete') }}" class="mt-3 flex gap-2">
                    @csrf
                    <input name="confirmation" type="text" required placeholder="HAPUS"
                           class="w-40 rounded-lg border p-2 text-sm">
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm text-white">Ajukan penghapusan</button>
                </form>
            @endif
        </section>

        <p class="text-center text-sm">
            <a href="{{ route('profile.show') }}" class="text-blue-600 underline">&larr; Kembali ke profil</a>
        </p>
    </main>
</body>
</html>