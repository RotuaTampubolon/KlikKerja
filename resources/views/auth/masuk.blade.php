<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - KlikKerja</title>
    {{-- Memuat CSS Tailwind hasil build Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 flex flex-col items-center justify-center p-4">
    <main class="w-full max-w-md bg-white rounded-xl shadow p-6 sm:p-8">
        <div class="text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600 font-bold text-lg">
                KK
            </div>
            <h1 class="mt-4 text-2xl font-bold text-gray-900">Masuk ke KlikKerja</h1>
            <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                Masuk untuk mencari atau menawarkan pekerjaan informal dengan mudah.
            </p>
        </div>

        {{-- Pesan error dari controller (withErrors) --}}
        @error('google')
            <div class="mt-5 flex items-start gap-2.5 rounded-lg border border-red-200 bg-red-50 p-3 text-sm text-red-700" role="alert">
                <svg class="h-5 w-5 shrink-0 text-red-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-8-5a.75.75 0 01.75.75v4.5a.75.75 0 01-1.5 0v-4.5A.75.75 0 0110 5zm0 10a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
                <p>{{ $message }}</p>
            </div>
        @enderror

        <div class="mt-6">
            <a href="{{ route('auth.google.redirect') }}"
               class="inline-flex w-full items-center justify-center gap-3 rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-white">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/>
                        <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                    </svg>
                </span>
                <span>Masuk dengan Google</span>
            </a>
        </div>

        <div class="mt-6 flex items-start gap-3 rounded-lg border border-blue-100 bg-blue-50 p-3.5 text-left">
            <svg class="h-5 w-5 shrink-0 text-blue-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
            </svg>
            <div class="text-xs sm:text-sm text-gray-700 leading-relaxed">
                <p class="font-semibold text-gray-900">Baru pertama kali masuk?</p>
                <p class="mt-0.5">
                    Anda cukup masuk memakai akun Google tanpa perlu membuat kata sandi baru. Setelah itu, pilih peran sebagai <span class="font-medium text-gray-900">Pencari Kerja</span> atau <span class="font-medium text-gray-900">Pemberi Kerja</span>.
                </p>
            </div>
        </div>
    </main>

    <p class="mt-6 text-center text-xs text-gray-500">
        KlikKerja &mdash; Platform pencarian kerja informal
    </p>
</body>
</html>