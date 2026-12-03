{{-- Syarat & Ketentuan. PENTING: isi ini DRAF kerja tim, belum ditinjau ahli hukum. --}}
@extends('layouts.publik')

@section('judul', 'Syarat & Ketentuan')

@section('konten')
    <article class="mx-auto max-w-3xl px-4 py-12">
        <h1 class="text-2xl font-bold">Syarat &amp; Ketentuan</h1>
        {{-- Nomor versi dibaca dari config/legal.php (milik modul Akun). Pencatatan persetujuan pengguna memakai nilai yang sama. --}}
        <p class="mt-1 text-sm text-gray-500">Versi {{ config('legal.terms_version') }}</p>

        {{-- Pemberitahuan kejujuran: dokumen hukum harus ditinjau sebelum peluncuran (PRD 12.2) --}}
        <p class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-900" role="note">
            Dokumen ini masih berupa draf dan akan ditinjau sebelum peluncuran.
        </p>

        <div class="mt-8 space-y-6 text-sm leading-6 text-gray-700">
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
                <ul class="mt-2 list-disc space-y-1 pl-5">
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
    </article>
@endsection