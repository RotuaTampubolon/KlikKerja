{{-- Kebijakan Privasi. PENTING: DRAF kerja tim. Masa penyimpanan dokumen BELUM ditetapkan (PRD 12.2),
     jadi halaman ini mengatakannya terus terang, bukan mengarang angka. --}}
@extends('layouts.publik')

@section('judul', 'Kebijakan Privasi')

@section('konten')
    <section class="bg-gray-50 py-10 sm:py-12">
        <article class="mx-auto max-w-3xl px-4 sm:px-6">
            <nav aria-label="Breadcrumb" class="mb-4 text-xs sm:text-sm text-gray-500">
                <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
                <span class="mx-1.5">/</span>
                <span class="font-medium text-gray-900">Kebijakan Privasi</span>
            </nav>

            <div class="rounded-xl bg-white p-6 sm:p-8 shadow">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-100 pb-4">
                    <h1 class="text-2xl font-bold text-gray-900">Kebijakan Privasi</h1>
                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                        Versi {{ config('legal.privacy_version') }}
                    </span>
                </div>

                <div class="mt-5 flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="note">
                    <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-semibold">Catatan draf dokumen</p>
                        <p class="mt-0.5">Dokumen ini masih berupa draf dan akan ditinjau terhadap peraturan pelindungan data pribadi yang berlaku sebelum peluncuran.</p>
                    </div>
                </div>

                <div class="mt-7 space-y-6 text-sm leading-relaxed text-gray-700">
                    <section>
                        <h2 class="text-base font-semibold text-gray-900">1. Data yang kami kumpulkan</h2>
                        <ul class="mt-2 list-disc space-y-1.5 pl-5">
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
                        <ul class="mt-2 list-disc space-y-1.5 pl-5">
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
            </div>
        </article>
    </section>
@endsection