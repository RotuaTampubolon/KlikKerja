{{-- Syarat & Ketentuan. PENTING: isi ini DRAF kerja tim, belum ditinjau ahli hukum. --}}
@extends('layouts.publik')

@section('judul', 'Syarat & Ketentuan')

@section('konten')
    <section class="bg-gray-50 py-10 sm:py-12">
        <article class="mx-auto max-w-3xl px-4 sm:px-6">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs sm:text-sm text-gray-500">
                <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
                <span class="mx-1.5">/</span>
                <span class="font-medium text-gray-900">Syarat &amp; Ketentuan</span>
            </nav>

            <div class="rounded-xl bg-white p-6 sm:p-8 shadow">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-4">
                    <h1 class="text-2xl font-bold text-gray-900">Syarat &amp; Ketentuan</h1>
                    {{-- Nomor versi dibaca dari config/legal.php (milik modul Akun). Pencatatan persetujuan pengguna memakai nilai yang sama. --}}
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                        Versi {{ config('legal.terms_version') }}
                    </span>
                </div>

                {{-- Pemberitahuan kejujuran: dokumen hukum harus ditinjau sebelum peluncuran (PRD 12.2) --}}
                <div class="mt-5 flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="note">
                    <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-semibold">Catatan draf dokumen</p>
                        <p class="mt-0.5">Dokumen ini masih berupa draf dan akan ditinjau sebelum peluncuran.</p>
                    </div>
                </div>

                <div class="mt-7 space-y-6 text-sm leading-relaxed text-gray-700">
                    <section>
                        <h2 class="text-base font-semibold text-gray-900">1. Tentang layanan</h2>
                        <p class="mt-2">KlikKerja adalah aplikasi web yang mempertemukan pencari kerja dengan pemberi kerja untuk pekerjaan informal. KlikKerja tidak mengelola pembayaran upah, kontrak kerja formal, maupun jaminan sosial. Kesepakatan kerja dilakukan langsung oleh kedua pihak di luar KlikKerja.</p>
                    </section>
                    <section>
                        <h2 class="text-base font-semibold text-gray-900">2. Akun dan verifikasi</h2>
                        <p class="mt-2">Pengguna masuk dengan akun Google dan memilih satu peran yang tidak dapat diubah. Untuk memakai fitur utama, pengguna wajib memverifikasi nomor WhatsApp dan identitasnya melalui foto KTP serta selfie memegang KTP yang diperiksa Admin.</p>
                    </section>
                    <section>
                        <h2 class="text-base font-semibold text-gray-900">3. Kewajiban pengguna</h2>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5">
                            <li>Memberikan informasi dan dokumen yang benar.</li>
                            <li>Tidak memasang lowongan palsu atau menyesatkan.</li>
                            <li>Tidak memasang lowongan yang melibatkan pekerja anak, eksploitasi, atau pekerjaan berbahaya tanpa perlindungan.</li>
                            <li>Tidak meminta uang dari pencari kerja untuk mendapatkan pekerjaan.</li>
                        </ul>
                    </section>
                    <section>
                        <h2 class="text-base font-semibold text-gray-900">4. Moderasi dan sanksi</h2>
                        <p class="mt-2">Admin dapat menyembunyikan atau menghapus konten yang melanggar, memberi peringatan, menangguhkan sementara, atau memblokir akun yang melanggar ketentuan.</p>
                    </section>
                    <section>
                        <h2 class="text-base font-semibold text-gray-900">5. Biaya</h2>
                        <p class="mt-2">Pencari kerja tidak dikenakan biaya untuk mendaftar, melamar, atau memperoleh pekerjaan.</p>
                    </section>
                    <section>
                        <h2 class="text-base font-semibold text-gray-900">6. Perubahan ketentuan</h2>
                        <p class="mt-2">Ketentuan dapat berubah. Setiap perubahan isi diberi nomor versi baru, dan pengguna dapat diminta menyetujui ulang.</p>
                    </section>
                </div>
            </div>
        </article>
    </section>
@endsection