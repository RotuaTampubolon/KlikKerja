{{-- Beranda (PRD 9): memperkenalkan KlikKerja dan mengarahkan pengunjung untuk masuk.
     SENGAJA tanpa daftar lowongan dan tanpa kotak pencarian: pencarian lowongan mensyaratkan login. --}}
@extends('layouts.publik')

@section('konten')
    <section class="mx-auto max-w-5xl px-4 py-16 text-center">
        <h1 class="mx-auto max-w-2xl text-3xl font-bold tracking-tight sm:text-4xl">
            Cari kerja dan cari tenaga kerja, dengan lebih jelas dan aman.
        </h1>
        <p class="mx-auto mt-4 max-w-xl text-gray-600">
            KlikKerja mempertemukan pencari kerja dengan individu atau usaha kecil yang membutuhkan tenaga kerja:
            pegawai warung, asisten rumah tangga, tukang, buruh tani, dan pekerjaan informal sejenis.
        </p>

        {{-- Ajakan bertindak, mengikuti keadaan pengunjung --}}
        <div class="mt-8">
            @guest
                {{-- Pengunjung belum masuk: arahkan ke halaman masuk --}}
                <a href="{{ route('login') }}" class="inline-block rounded-lg bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">
                    Masuk dengan Google
                </a>
            @else
                {{-- Sudah masuk. verification_status adalah enum, dibandingkan lewat ->value --}}
                @if (auth()->user()->verification_status->value === 'verified')
                    <p class="font-medium text-emerald-700">Akun Anda sudah terverifikasi.</p>
                @else
                    <a href="{{ route('verifikasi.show') }}" class="inline-block rounded-lg bg-blue-600 px-6 py-3 font-medium text-white hover:bg-blue-700">
                        Lengkapi verifikasi akun
                    </a>
                @endif
            @endguest
        </div>

        <p class="mt-4 text-sm">
            <a href="{{ route('cara-kerja') }}" class="text-gray-600 underline hover:text-gray-900">Lihat cara kerjanya</a>
        </p>
    </section>

    {{-- Tiga alasan percaya, diambil dari rancangan produk (PRD) --}}
    <section class="border-t bg-white">
        <div class="mx-auto grid max-w-5xl gap-6 px-4 py-12 sm:grid-cols-3">
            <div>
                <h2 class="font-semibold">Pengguna terverifikasi</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Pencari kerja dan pemberi kerja melewati verifikasi nomor WhatsApp dan pemeriksaan identitas oleh Admin sebelum memakai fitur utama.
                </p>
            </div>
            <div>
                <h2 class="font-semibold">Kontak dibuka setelah diterima</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Nomor WhatsApp dan alamat lengkap baru terlihat oleh kedua pihak setelah lamaran diterima.
                </p>
            </div>
            <div>
                <h2 class="font-semibold">Tanpa biaya bagi pencari kerja</h2>
                <p class="mt-2 text-sm text-gray-600">
                    Pencari kerja tidak dikenakan biaya untuk mendaftar, melamar, atau mendapatkan pekerjaan.
                </p>
            </div>
        </div>
    </section>
@endsection