{{-- Kebijakan Privasi. PENTING: DRAF kerja tim. Masa penyimpanan dokumen BELUM ditetapkan (PRD 12.2),
     jadi halaman ini mengatakannya terus terang, bukan mengarang angka. --}}
@extends('layouts.publik')

@section('judul', 'Kebijakan Privasi')

@section('konten')
    <article class="mx-auto max-w-3xl px-4 py-12">
        <h1 class="text-2xl font-bold">Kebijakan Privasi</h1>
        <p class="mt-1 text-sm text-gray-500">Versi {{ config('legal.privacy_version') }}</p>

        <p class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-900" role="note">
            Dokumen ini masih berupa draf dan akan ditinjau terhadap peraturan pelindungan data pribadi yang berlaku sebelum peluncuran.
        </p>

        <div class="mt-8 space-y-6 text-sm leading-6 text-gray-700">
            <section>
                <h2 class="text-base font-semibold text-gray-900">1. Data yang kami kumpulkan</h2>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    <li>Data akun Google: nama, alamat email, dan foto profil.</li>
                    <li>Nomor WhatsApp yang Anda verifikasi dengan kode OTP.</li>
                    <li>Foto KTP dan selfie memegang KTP untuk pemeriksaan identitas.</li>
                    <li>Data profil, lowongan, lamaran, dan catatan aktivitas yang diperlukan untuk menjalankan layanan.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-base font-semibold text-gray-900">2. Untuk apa data dipakai</h2>
                <p class="mt-2">Foto KTP dan selfie hanya digunakan untuk memeriksa identitas dan menangani keamanan yang sah. Dokumen tidak dipakai untuk tujuan lain dan tidak ditampilkan pada profil publik.</p>
            </section>

            <section>
                <h2 class="text-base font-semibold text-gray-900">3. Siapa yang dapat melihat data Anda</h2>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    <li>Foto KTP dan selfie disimpan secara tertutup dan hanya dapat dibuka oleh Admin yang berwenang. Setiap pembukaan tercatat.</li>
                    <li>Nomor WhatsApp dan alamat lengkap tidak tampil di halaman publik. Keduanya baru terbuka bagi kedua pihak setelah lamaran diterima.</li>
                    <li>Kami tidak menjual data pengguna.</li>
                </ul>
            </section>

            <section>
                <h2 class="text-base font-semibold text-gray-900">4. Masa penyimpanan</h2>
                {{-- Sengaja tidak mengarang angka. Keputusan retensi masih terbuka di PRD. --}}
                <p class="mt-2">Masa penyimpanan dokumen identitas dan prosedur penghapusannya akan ditetapkan sebelum peluncuran.</p>
            </section>

            <section>
                <h2 class="text-base font-semibold text-gray-900">5. Hak Anda</h2>
                <p class="mt-2">Anda dapat mengajukan permintaan penghapusan akun sesuai prosedur dan ketentuan retensi data yang berlaku.</p>
            </section>
        </div>
    </article>
@endsection