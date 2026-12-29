@extends('layouts.publik')

@section('judul', 'Syarat & Ketentuan')

@section('konten')
    <article class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-12">
        <div class="max-w-prose">
            <x-ui.page-header title="Syarat &amp; Ketentuan" />
            <p class="mt-4 text-base text-muted">Versi {{ config('legal.terms_version') }}</p>

            <x-ui.alert class="mt-5" variant="warning" role="note">
                Dokumen ini masih berupa draf dan akan ditinjau sebelum peluncuran.
            </x-ui.alert>

            <div class="mt-8 space-y-7 text-base leading-7 text-muted">
                <section>
                    <h2 class="text-lg font-semibold text-ink">1. Tentang layanan</h2>
                    <p class="mt-2">KlikKerja adalah aplikasi web yang mempertemukan pencari kerja dengan pemberi kerja untuk pekerjaan informal. KlikKerja tidak mengelola pembayaran upah, kontrak kerja formal, maupun jaminan sosial. Kesepakatan kerja dilakukan langsung oleh kedua pihak di luar KlikKerja.</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-ink">2. Akun dan verifikasi</h2>
                    <p class="mt-2">Pengguna masuk dengan email dan kata sandi, atau dengan akun Google, lalu memilih satu peran yang tidak dapat diubah. Untuk memakai fitur utama, pengguna wajib memverifikasi nomor WhatsApp dan identitasnya melalui foto KTP serta selfie memegang KTP yang diperiksa Admin.</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-ink">3. Kewajiban pengguna</h2>
                    <ul class="mt-2 list-disc space-y-2 pl-5">
                        <li>Memberikan informasi dan dokumen yang benar.</li>
                        <li>Tidak memasang lowongan palsu atau menyesatkan.</li>
                        <li>Tidak memasang lowongan yang melibatkan pekerja anak, eksploitasi, atau pekerjaan berbahaya tanpa perlindungan.</li>
                        <li>Tidak meminta uang dari pencari kerja untuk mendapatkan pekerjaan.</li>
                    </ul>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-ink">4. Moderasi dan sanksi</h2>
                    <p class="mt-2">Admin dapat menyembunyikan atau menghapus konten yang melanggar, memberi peringatan, menangguhkan sementara, atau memblokir akun yang melanggar ketentuan.</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-ink">5. Biaya</h2>
                    <p class="mt-2">Pencari kerja tidak dikenakan biaya untuk mendaftar, melamar, atau memperoleh pekerjaan.</p>
                </section>
                <section>
                    <h2 class="text-lg font-semibold text-ink">6. Perubahan ketentuan</h2>
                    <p class="mt-2">Ketentuan dapat berubah. Setiap perubahan isi diberi nomor versi baru, dan pengguna dapat diminta menyetujui ulang.</p>
                </section>
            </div>
        </div>
    </article>
@endsection
