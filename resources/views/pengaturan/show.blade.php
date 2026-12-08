<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Akun - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('profile.show') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Kembali ke Profil
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('profile.show') }}" class="hover:text-gray-700">Profil</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Pengaturan Akun</span>
        </nav>

        @if (session('status'))
            <div class="flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-800">
                <svg class="h-5 w-5 shrink-0 text-green-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                </svg>
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <ul class="list-disc rounded-lg border border-red-200 bg-red-50 p-3.5 pl-8 text-sm text-red-700">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif

        <section class="rounded-xl bg-white p-6 shadow">
            <h1 class="text-xl font-bold text-gray-900">Pengaturan Akun</h1>

            <div class="mt-4 flex items-center gap-4 rounded-lg border border-gray-200 bg-gray-50 p-4">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-14 w-14 shrink-0 rounded-full border border-gray-200 object-cover" referrerpolicy="no-referrer">
                @endif
                <div class="min-w-0 text-sm">
                    <p class="font-medium text-gray-900 truncate">{{ $user->email }}</p>
                    <p class="mt-0.5 text-xs text-gray-500">Email dan foto mengikuti akun Google Anda.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('settings.update') }}" class="mt-5 space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-800">Nama</label>
                    <input id="name" name="name" type="text" maxlength="100" required
                           value="{{ old('name', $user->name) }}"
                           class="mt-1.5 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                </div>
                <div class="flex justify-end">
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-red-200 bg-white p-6 shadow">
            <h2 class="text-lg font-semibold text-red-700">Hapus akun</h2>

            @if ($user->deletion_requested_at)
                <div class="mt-3 flex items-start gap-2.5 rounded-lg border border-amber-200 bg-amber-50 p-3.5 text-sm text-amber-900">
                    <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <p>
                        Penghapusan diajukan pada
                        <strong>{{ $user->deletion_requested_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB</strong>.
                    </p>
                </div>
            @else
                <p class="mt-2 text-sm text-gray-700 leading-relaxed">
                    Mengajukan penghapusan akun tidak langsung menghapus data. Ketik <strong>HAPUS</strong> untuk melanjutkan.
                </p>
                <form method="POST" action="{{ route('settings.delete') }}" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-center">
                    @csrf
                    <input name="confirmation" type="text" required placeholder="HAPUS"
                           class="w-full sm:w-44 rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500">
                    <button type="submit"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                        Ajukan penghapusan
                    </button>
                </form>
            @endif
        </section>
    </main>
</body>
</html>