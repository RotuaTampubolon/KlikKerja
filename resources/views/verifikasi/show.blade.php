<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Nomor WhatsApp - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-gray-50 px-4 py-8 text-gray-900 sm:px-6">
    <main class="mx-auto w-full max-w-xl">
        <div class="rounded-xl bg-white p-6 shadow sm:p-8">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600 font-bold text-base">
                    KK
                </div>
                <div>
                    <p class="text-xs font-medium text-gray-500">Verifikasi akun</p>
                    <h1 class="text-xl font-bold text-gray-900">Verifikasi Identitas &amp; WhatsApp</h1>
                </div>
            </div>

            {{-- Alur langkah bernomor --}}
            <div class="relative mt-6 grid grid-cols-3 gap-2 border-b border-gray-100 pb-6 text-center">
                <div class="flex flex-col items-center">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full {{ ($nomorTerverifikasi || $sedangDiperiksa) ? 'bg-blue-600 text-white' : 'bg-blue-50 text-blue-600 ring-2 ring-blue-200' }} text-xs font-bold">1</span>
                    <span class="mt-1.5 text-xs font-medium text-gray-700">OTP WhatsApp</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $sedangDiperiksa ? 'bg-blue-600 text-white' : ($nomorTerverifikasi ? 'bg-blue-50 text-blue-600 ring-2 ring-blue-200' : 'bg-gray-100 text-gray-500') }} text-xs font-bold">2</span>
                    <span class="mt-1.5 text-xs font-medium text-gray-700">KTP &amp; Selfie</span>
                </div>
                <div class="flex flex-col items-center">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full {{ $sedangDiperiksa ? 'bg-blue-50 text-blue-600 ring-2 ring-blue-200' : 'bg-gray-100 text-gray-500' }} text-xs font-bold">3</span>
                    <span class="mt-1.5 text-xs font-medium text-gray-700">Periksa Admin</span>
                </div>
            </div>

            {{-- Pesan sukses (mis. "Kode telah dikirim"), dikirim controller lewat ->with('status', ...) --}}
            @if (session('status'))
                <div class="mt-5 flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-800" role="status">
                    <svg class="h-5 w-5 shrink-0 text-green-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            {{-- Pesan penolakan dari OtpService (terlalu cepat, kode salah, dst), kunci error 'otp' --}}
            @error('otp')
                <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700" role="alert">
                    {{ $message }}
                </div>
            @enderror

            {{-- Penolakan pengiriman dokumen dari VerificationService (OTP belum selesai, sedang diperiksa, dst), kunci error 'dokumen' --}}
            @error('dokumen')
                <div class="mt-5 rounded-lg border border-red-200 bg-red-50 p-3.5 text-sm text-red-700" role="alert">
                    {{ $message }}
                </div>
            @enderror

            @if ($sedangDiperiksa)
                {{-- KONDISI 1: dokumen sudah dikirim, tinggal menunggu Admin --}}
                <div class="mt-6 flex items-start gap-3 rounded-lg border border-blue-100 bg-blue-50 p-4 text-sm text-gray-700">
                    <svg class="h-5 w-5 shrink-0 text-blue-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a.75.75 0 000 1.5h.253a.25.25 0 01.244.304l-.459 2.066A1.75 1.75 0 0010.747 15H11a.75.75 0 000-1.5h-.253a.25.25 0 01-.244-.304l.459-2.066A1.75 1.75 0 009.253 9H9z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-semibold text-gray-900">Sedang diperiksa Admin</p>
                        <p class="mt-1 leading-relaxed">
                            Dokumen Anda sedang diperiksa oleh Admin. Kami akan memberi tahu Anda setelah pemeriksaan selesai.
                        </p>
                    </div>
                </div>

            @elseif ($nomorTerverifikasi)
                {{-- KONDISI 2: nomor sudah lolos OTP, saatnya mengunggah dokumen identitas --}}
                <p class="mt-6 text-sm leading-relaxed text-gray-600">
                    Nomor <strong class="text-gray-900">{{ $nomorTerverifikasi }}</strong> sudah terverifikasi.
                </p>

                {{-- Jika pengajuan sebelumnya ditolak, tampilkan alasannya agar pengguna tahu apa yang diperbaiki --}}
                @if ($alasanPenolakan)
                    <div class="mt-4 flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="alert">
                        <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <p class="font-semibold">Verifikasi sebelumnya ditolak</p>
                            <p class="mt-1">{{ $alasanPenolakan }}</p>
                            <p class="mt-1">Silakan unggah ulang dokumen Anda.</p>
                        </div>
                    </div>
                @endif

                <h2 class="mt-6 text-lg font-semibold text-gray-900">Unggah dokumen identitas</h2>
                {{-- Penjelasan tujuan pengumpulan data (PRD 12.2) --}}
                <p class="mt-1 text-sm leading-relaxed text-gray-600">
                    Foto KTP dan selfie hanya dipakai untuk memeriksa identitas Anda. Dokumen disimpan tertutup
                    dan hanya dapat dilihat Admin yang berwenang.
                </p>

                {{-- enctype multipart/form-data WAJIB agar browser mengirim isi file --}}
                <form method="POST" action="{{ route('verifikasi.dokumen.store') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="ktp" class="block text-sm font-medium text-gray-800">Foto KTP</label>
                        {{-- accept hanya membantu pengguna memilih file; pemeriksaan sebenarnya ada di server --}}
                        <input id="ktp" type="file" name="ktp" accept="image/jpeg,image/png" required
                               class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
                        @error('ktp')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="selfie" class="block text-sm font-medium text-gray-800">Selfie memegang KTP</label>
                        <input id="selfie" type="file" name="selfie" accept="image/jpeg,image/png" required
                               class="mt-1.5 block w-full rounded-lg border border-gray-300 bg-gray-50 p-1.5 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-blue-50 file:px-3.5 file:py-2 file:text-sm file:font-medium file:text-blue-700 hover:file:bg-blue-100">
                        @error('selfie')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="text-xs leading-relaxed text-gray-500">
                        Format JPG, JPEG, atau PNG. Maksimal 4 MB per file. Pastikan tulisan pada KTP terbaca jelas.
                    </p>

                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Kirim dokumen
                    </button>
                </form>

            @elseif ($nomorAktif)
                {{-- KONDISI 3: kode sudah dikirim, pengguna diminta mengetik kode --}}
                <h2 class="mt-6 text-lg font-semibold text-gray-900">Masukkan kode verifikasi</h2>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">
                    Kode 6 angka telah dikirim ke <strong class="text-gray-900">{{ $nomorAktif }}</strong>
                    dan berlaku 5 menit.
                </p>

                <form method="POST" action="{{ route('verifikasi.otp.cek') }}" class="mt-5 space-y-4">
                    {{-- Token anti-CSRF: wajib di setiap form POST Laravel --}}
                    @csrf
                    {{-- Nomor dikirim kembali. Aman diubah-ubah: OtpService hanya mengenali pasangan (akun ini, nomor ini). --}}
                    <input type="hidden" name="nomor" value="{{ $nomorAktif }}">

                    <div>
                        <label for="kode" class="block text-sm font-medium text-gray-800">Kode verifikasi</label>
                        {{-- inputmode numeric = keyboard angka di HP; one-time-code = browser menawarkan isi otomatis --}}
                        <input id="kode" type="text" name="kode" inputmode="numeric" autocomplete="one-time-code"
                               maxlength="7" required autofocus placeholder="123456"
                               class="mt-1.5 w-full rounded-lg border border-gray-300 px-4 py-2.5 text-center text-lg font-semibold tracking-widest text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        {{-- Pesan validasi Form Request (mis. kode bukan 6 angka) --}}
                        @error('kode')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Verifikasi
                    </button>
                </form>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm">
                    {{-- Kirim ulang = form kecil yang memanggil endpoint kirim dengan nomor yang sama --}}
                    <form method="POST" action="{{ route('verifikasi.otp.kirim') }}">
                        @csrf
                        <input type="hidden" name="nomor" value="{{ $nomorAktif }}">
                        <button type="submit" class="font-medium text-blue-600 underline hover:text-blue-700">
                            Kirim ulang kode
                        </button>
                    </form>

                    <a href="{{ route('verifikasi.show', ['ganti' => 1]) }}" class="text-gray-500 underline hover:text-gray-700">
                        Gunakan nomor lain
                    </a>
                </div>
            @else
                {{-- KONDISI 4: belum ada nomor, tampilkan form nomor --}}
                <h2 class="mt-6 text-lg font-semibold text-gray-900">Verifikasi nomor WhatsApp</h2>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">
                    Kami akan mengirim kode 6 angka ke WhatsApp Anda untuk memastikan nomor ini milik Anda.
                </p>

                <form method="POST" action="{{ route('verifikasi.otp.kirim') }}" class="mt-5 space-y-4">
                    @csrf

                    <div>
                        <label for="nomor" class="block text-sm font-medium text-gray-800">Nomor WhatsApp</label>
                        {{-- old('nomor') mengisi ulang isian jika validasi gagal --}}
                        <input id="nomor" type="tel" name="nomor" value="{{ old('nomor') }}" required autofocus
                               placeholder="0812 3456 7890"
                               class="mt-1.5 w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        @error('nomor')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Kirim kode
                    </button>
                </form>
            @endif
        </div>

        {{-- Logout memakai POST + token CSRF, bukan link biasa (sama seperti halaman pilih peran) --}}
        <form method="POST" action="{{ route('logout') }}" class="mt-5 text-center">
            @csrf
            <button type="submit" class="text-sm text-gray-500 underline hover:text-gray-700">Keluar</button>
        </form>
    </main>
</body>

</html>