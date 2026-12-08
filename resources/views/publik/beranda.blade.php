{{-- Beranda (PRD 9): memperkenalkan KlikKerja dan mengarahkan pengunjung untuk masuk.
     SENGAJA tanpa daftar lowongan dan tanpa kotak pencarian: pencarian lowongan mensyaratkan login. --}}
@extends('layouts.publik')

@section('konten')
    {{-- Hero: latar putih --}}
    <section class="bg-white">
        <div class="mx-auto max-w-5xl px-4 py-14 sm:px-6 sm:py-20 text-center">
            <span class="inline-flex items-center rounded-full bg-blue-50 px-3.5 py-1 text-xs font-medium text-blue-700">
                Platform Kerja Informal
            </span>
            <h1 class="mx-auto mt-4 max-w-2xl text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                Cari kerja dan cari tenaga kerja, dengan lebih jelas dan aman.
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-base text-gray-600 leading-relaxed">
                KlikKerja mempertemukan pencari kerja dengan individu atau usaha kecil yang membutuhkan tenaga kerja:
                pegawai warung, asisten rumah tangga, tukang, buruh tani, dan pekerjaan informal sejenis.
            </p>

            {{-- Ajakan bertindak, mengikuti keadaan pengunjung --}}
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
                @guest
                    {{-- Pengunjung belum masuk: arahkan ke halaman masuk --}}
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                        Masuk dengan Google
                    </a>
                @else
                    {{-- Sudah masuk. verification_status adalah enum, dibandingkan lewat ->value --}}
                    @if (auth()->user()->verification_status->value === 'verified')
                        <span class="inline-flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-sm font-medium text-emerald-700">
                            <svg class="h-4 w-4 text-emerald-600" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                            </svg>
                            Akun Anda sudah terverifikasi.
                        </span>
                    @else
                        <a href="{{ route('verifikasi.show') }}"
                           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                            Lengkapi verifikasi akun
                        </a>
                    @endif
                @endguest

                <a href="{{ route('cara-kerja') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-6 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Lihat cara kerjanya
                </a>
            </div>
        </div>
    </section>

    {{-- Tiga alasan percaya, diambil dari rancangan produk (PRD): latar abu-abu muda --}}
    <section class="bg-gray-50 py-12 sm:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="text-center">
                <h2 class="text-2xl font-bold text-gray-900">Mengapa memakai KlikKerja?</h2>
                <p class="mt-2 text-sm text-gray-600">Dirancang praktis agar pencari kerja dan pemberi kerja kecil lebih tenang.</p>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-3">
                <div class="rounded-xl bg-white p-6 shadow">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Pengguna terverifikasi</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                        Pencari kerja dan pemberi kerja melewati verifikasi nomor WhatsApp dan pemeriksaan identitas oleh Admin sebelum memakai fitur utama.
                    </p>
                </div>

                <div class="rounded-xl bg-white p-6 shadow">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.847 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 0 1-.825-.242m9.345-8.334a2.126 2.126 0 0 0-.476-.095 48.64 48.64 0 0 0-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.621-1.152-3.026-2.76-3.235A48.455 48.455 0 0 0 11.25 3c-2.115 0-4.198.137-6.24.402-1.608.209-2.76 1.614-2.76 3.235v6.226c0 1.621 1.152 3.026 2.76 3.235.577.075 1.157.14 1.74.194V21l4.155-4.155" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Kontak dibuka setelah diterima</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                        Nomor WhatsApp dan alamat lengkap baru terlihat oleh kedua pihak setelah lamaran diterima.
                    </p>
                </div>

                <div class="rounded-xl bg-white p-6 shadow">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Tanpa biaya bagi pencari kerja</h3>
                    <p class="mt-2 text-sm text-gray-600 leading-relaxed">
                        Pencari kerja tidak dikenakan biaya untuk mendaftar, melamar, atau mendapatkan pekerjaan.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Alur singkat bernomor: latar putih --}}
    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-5xl px-4 sm:px-6">
            <div class="text-center">
                <h2 class="text-2xl font-bold text-gray-900">Mulai dalam 3 langkah sederhana</h2>
                <p class="mt-2 text-sm text-gray-600">Alur jelas dari pendaftaran hingga terhubung lewat WhatsApp.</p>
            </div>

            <div class="relative mt-10 grid gap-8 md:grid-cols-3">
                <div class="hidden md:block absolute top-5 left-[18%] right-[18%] border-t-2 border-dashed border-blue-200" aria-hidden="true"></div>

                <div class="relative flex flex-col items-center text-center">
                    <div class="z-10 flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600 ring-4 ring-white">
                        1
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Masuk &amp; Pilih Peran</h3>
                    <p class="mt-1.5 text-sm text-gray-600">Masuk dengan akun Google, lalu pilih sebagai Pencari Kerja atau Pemberi Kerja.</p>
                </div>

                <div class="relative flex flex-col items-center text-center">
                    <div class="z-10 flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600 ring-4 ring-white">
                        2
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Verifikasi Identitas</h3>
                    <p class="mt-1.5 text-sm text-gray-600">Verifikasi nomor WhatsApp dengan OTP, lalu unggah KTP dan selfie untuk diperiksa Admin.</p>
                </div>

                <div class="relative flex flex-col items-center text-center">
                    <div class="z-10 flex h-10 w-10 items-center justify-center rounded-full bg-blue-50 text-sm font-bold text-blue-600 ring-4 ring-white">
                        3
                    </div>
                    <h3 class="mt-4 font-semibold text-gray-900">Terhubung Lewat WhatsApp</h3>
                    <p class="mt-1.5 text-sm text-gray-600">Lamar atau pasang lowongan. Kontak WhatsApp terbuka setelah lamaran diterima.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA penutup gelap --}}
    <section class="bg-blue-950 text-white">
        <div class="mx-auto max-w-5xl px-4 py-12 sm:px-6 sm:py-14 text-center">
            <h2 class="text-2xl font-bold">Siap mulai di KlikKerja?</h2>
            <p class="mx-auto mt-2 max-w-xl text-sm text-blue-100">
                Masuk sekarang untuk melengkapi profil dan verifikasi akun Anda.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                @guest
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-blue-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-blue-400 transition-colors">
                        Masuk dengan Google
                    </a>
                @else
                    <a href="{{ route('profile.show') }}"
                       class="rounded-lg bg-blue-500 px-6 py-2.5 text-sm font-medium text-white hover:bg-blue-400 transition-colors">
                        Buka Profil Saya
                    </a>
                @endguest
                <a href="{{ route('cara-kerja') }}"
                   class="rounded-lg border border-white/40 px-6 py-2.5 text-sm font-medium text-white hover:bg-white/10 transition-colors">
                    Pelajari Cara Kerja
                </a>
            </div>
        </div>
    </section>
@endsection