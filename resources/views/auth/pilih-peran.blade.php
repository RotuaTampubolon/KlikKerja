<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Peran - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900 flex flex-col items-center justify-center p-4 sm:p-6">
    <main class="w-full max-w-2xl">
        <div class="rounded-xl bg-white p-6 shadow sm:p-8">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 font-bold text-base">
                    KK
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Langkah pendaftaran</p>
                    <p class="text-sm font-semibold text-gray-900">KlikKerja</p>
                </div>
            </div>

            <div class="mt-6">
                <h1 class="text-2xl font-bold text-gray-900">Pilih peran Anda</h1>
                <p class="mt-1.5 text-sm text-gray-600 leading-relaxed">
                    Pilih peran yang sesuai dengan kebutuhan Anda di KlikKerja.
                </p>
            </div>

            <div class="mt-4 flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-3.5 text-sm">
                <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                </svg>
                <div class="text-xs sm:text-sm text-amber-900 leading-relaxed">
                    <p class="font-semibold">Perhatian sebelum memilih</p>
                    <p class="mt-0.5 text-amber-800">Peran hanya dapat dipilih satu kali dan tidak bisa diubah di kemudian hari.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('role.store') }}" class="mt-6 space-y-5">
                {{-- Token anti-CSRF: wajib di setiap form POST Laravel --}}
                @csrf

                <fieldset>
                    <legend class="mb-3 text-sm font-medium text-gray-800">Saya ingin bergabung sebagai:</legend>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="group relative flex cursor-pointer flex-col gap-3 rounded-xl border border-gray-200 bg-white p-5 transition hover:border-blue-300 hover:bg-gray-50 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:ring-2 has-[:checked]:ring-blue-100">
                            <input type="radio" name="role" value="seeker" class="peer sr-only" @checked(old('role') === 'seeker')>
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600 peer-checked:bg-blue-600 peer-checked:text-white transition-colors">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM3.75 20.25a7.5 7.5 0 0 1 16.5 0" />
                                </svg>
                            </span>
                            <span>
                                <span class="block font-semibold text-gray-900">Pencari Kerja</span>
                                <span class="mt-1 block text-xs leading-relaxed text-gray-600">Cari pekerjaan informal dan lamar lowongan yang sesuai.</span>
                            </span>
                            <span class="absolute right-4 top-4 hidden h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-white peer-checked:flex">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                </svg>
                            </span>
                        </label>

                        <label class="group relative flex cursor-pointer flex-col gap-3 rounded-xl border border-gray-200 bg-white p-5 transition hover:border-blue-300 hover:bg-gray-50 has-[:checked]:border-blue-600 has-[:checked]:bg-blue-50 has-[:checked]:ring-2 has-[:checked]:ring-blue-100">
                            <input type="radio" name="role" value="employer" class="peer sr-only" @checked(old('role') === 'employer')>
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600 peer-checked:bg-blue-600 peer-checked:text-white transition-colors">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M5.25 21V5.25A1.5 1.5 0 0 1 6.75 3.75h6a1.5 1.5 0 0 1 1.5 1.5V21m-5.25-9h3m-3 3h3m5.25-6.75h1.5a1.5 1.5 0 0 1 1.5 1.5V21" />
                                </svg>
                            </span>
                            <span>
                                <span class="block font-semibold text-gray-900">Pemberi Kerja</span>
                                <span class="mt-1 block text-xs leading-relaxed text-gray-600">Pasang lowongan dan temukan pekerja yang Anda butuhkan.</span>
                            </span>
                            <span class="absolute right-4 top-4 hidden h-5 w-5 items-center justify-center rounded-full bg-blue-600 text-white peer-checked:flex">
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                                </svg>
                            </span>
                        </label>
                    </div>
                </fieldset>

                @error('role')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror

                <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3.5 text-sm leading-relaxed text-gray-600">
                    <input type="checkbox" name="consent" value="1" class="mt-1 h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500" @checked(old('consent'))>
                    <span>
                        Saya menyetujui
                        <a href="/syarat-ketentuan" target="_blank" class="font-medium text-blue-600 underline hover:text-blue-700">Syarat dan Ketentuan</a>
                        serta
                        <a href="/kebijakan-privasi" target="_blank" class="font-medium text-blue-600 underline hover:text-blue-700">Kebijakan Privasi</a>.
                    </span>
                </label>

                @error('consent')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror

                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <span>Lanjutkan</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                    </svg>
                </button>
            </form>
        </div>

        {{-- Logout memakai POST + token CSRF, bukan link biasa --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-5 text-center">
            @csrf
            <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700">Keluar</button>
        </form>
    </main>
</body>
</html>