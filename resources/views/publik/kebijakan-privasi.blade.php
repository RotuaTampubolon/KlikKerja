@extends('layouts.publik')

@section('judul', 'Kebijakan Privasi')

@section('konten')
    <article class="mx-auto max-w-6xl px-4 py-10 sm:px-6 sm:py-12">
        <div class="max-w-prose">
            <x-ui.page-header title="Kebijakan Privasi" />
            <p class="mt-4 text-base text-muted">Versi {{ config('legal.privacy_version') }}</p>

            <x-ui.alert class="mt-5" variant="warning" role="note">
                Dokumen ini masih berupa draf dan akan ditinjau terhadap peraturan pelindungan data pribadi yang berlaku sebelum peluncuran.
            </x-ui.alert>

            <div class="mt-8 space-y-7 text-base leading-7 text-muted">
                <section>
                    <h2 class="text-lg font-semibold text-ink">1. Data yang kami kumpulkan</h2>
                    <ul class="mt-2 list-disc space-y-2 pl-5">
                        <li>Data akun: nama dan alamat email. Jika Anda masuk dengan Google, juga foto profil.</li>
                        <li>Kata sandi, jika Anda mendaftar dengan email. Kata sandi disimpan dalam bentuk teracak dan tidak bisa kami baca.</li>
                        <li>Nomor WhatsApp yang Anda verifikasi dengan kode OTP.</li>
                        <li>Foto KTP dan selfie memegang KTP untuk pemeriksaan identitas.</li>
                        <li>Data profil, lowongan, lamaran, dan catatan aktivitas yang diperlukan untuk menjalankan layanan.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-ink">2. Untuk apa data dipakai</h2>
                    <p class="mt-2">Foto KTP dan selfie hanya digunakan untuk memeriksa identitas dan menangani keamanan yang sah. Dokumen tidak dipakai untuk tujuan lain dan tidak ditampilkan pada profil publik.</p>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-ink">3. Siapa yang dapat melihat data Anda</h2>
                    <ul class="mt-2 list-disc space-y-2 pl-5">
                        <li>Foto KTP dan selfie disimpan secara tertutup dan hanya dapat dibuka oleh Admin yang berwenang. Setiap pembukaan tercatat.</li>
                        <li>Nomor WhatsApp dan alamat lengkap tidak tampil di halaman publik. Keduanya baru terbuka bagi kedua pihak setelah lamaran diterima.</li>
                        <li>Kami tidak menjual data pengguna.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-ink">4. Masa penyimpanan</h2>
                    <p class="mt-2">Masa penyimpanan dokumen identitas dan prosedur penghapusannya akan ditetapkan sebelum peluncuran.</p>
                </section>

                <section>
                    <h2 class="text-lg font-semibold text-ink">5. Hak Anda</h2>
                    <p class="mt-2">Anda dapat mengajukan permintaan penghapusan akun sesuai prosedur dan ketentuan retensi data yang berlaku.</p>
                </section>
            </div>
        </div>
    </article>
@endsection
