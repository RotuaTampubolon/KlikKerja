<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kode Verifikasi - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 flex items-center justify-center p-4">
    <main class="w-full max-w-sm rounded-xl bg-white p-6 shadow sm:p-8">
        <div class="text-center">
            <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600 font-bold text-base">
                KK
            </div>
            <h1 class="mt-3 text-xl font-bold text-gray-900">Kode verifikasi</h1>
            <p class="mt-1 text-sm text-gray-600 leading-relaxed">
                Masukkan kode 6 digit dari aplikasi authenticator Anda.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.2fa.store') }}" class="mt-6 space-y-4">
            @csrf

            {{-- inputmode numeric: keyboard angka di ponsel; one-time-code: bantu autofill --}}
            <input type="text" name="code" inputmode="numeric" pattern="[0-9]*" maxlength="6"
                   autocomplete="one-time-code" required autofocus placeholder="000000"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-center text-lg font-semibold tracking-widest text-gray-900 placeholder:text-gray-300 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">

            @error('code')
                <p class="text-sm text-red-600">{{ $message }}</p>
            @enderror

            <button type="submit"
                    class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                Verifikasi
            </button>
        </form>
    </main>
</body>
</html>