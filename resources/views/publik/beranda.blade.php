@extends('layouts.publik')

@section('konten')
    <section class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-[minmax(0,1.3fr)_minmax(16rem,0.7fr)] lg:items-center lg:gap-16">
        <div class="max-w-3xl">
            <p class="mb-4 text-sm font-semibold text-brand">Pekerjaan informal, langkah yang lebih jelas</p>
            <h1 class="max-w-[18ch] text-3xl font-semibold leading-tight tracking-tight text-ink sm:text-4xl">
                Cari kerja dan cari tenaga kerja, dengan lebih jelas dan aman.
            </h1>
            <p class="mt-5 max-w-prose text-lg leading-7 text-muted">
                KlikKerja mempertemukan pencari kerja dengan individu atau usaha kecil yang membutuhkan tenaga kerja:
                pegawai warung, asisten rumah tangga, tukang, buruh tani, dan pekerjaan informal sejenis.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                @guest
                    <x-ui.button href="{{ route('login') }}">Masuk dengan Google</x-ui.button>
                @else
                    @if (auth()->user()->verification_status->value === 'verified')
                        <x-ui.alert variant="success">Akun Anda sudah terverifikasi.</x-ui.alert>
                    @else
                        <x-ui.button href="{{ route('verifikasi.show') }}">Lengkapi verifikasi akun</x-ui.button>
                    @endif
                @endguest

                <x-ui.button href="{{ route('job-postings.public.index') }}" variant="secondary">Lihat lowongan</x-ui.button>
                <a href="{{ route('cara-kerja') }}" class="flex min-h-11 items-center rounded-control px-3 text-base font-medium text-brand hover:bg-brand-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                    Lihat cara kerjanya
                </a>
            </div>
        </div>

        <aside class="border-t border-line pt-6 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0">
            <h2 class="text-lg font-semibold text-ink">Informasi penting</h2>
            <ul class="mt-4 divide-y divide-line">
                <li class="py-4">
                    <h3 class="font-semibold text-ink">Pengguna terverifikasi</h3>
                    <p class="mt-1 text-base leading-6 text-muted">Pencari kerja dan pemberi kerja melewati verifikasi nomor WhatsApp dan pemeriksaan identitas oleh Admin sebelum memakai fitur utama.</p>
                </li>
                <li class="py-4">
                    <h3 class="font-semibold text-ink">Kontak dibuka setelah diterima</h3>
                    <p class="mt-1 text-base leading-6 text-muted">Nomor WhatsApp dan alamat lengkap baru terlihat oleh kedua pihak setelah lamaran diterima.</p>
                </li>
                <li class="py-4">
                    <h3 class="font-semibold text-ink">Tanpa biaya bagi pencari kerja</h3>
                    <p class="mt-1 text-base leading-6 text-muted">Pencari kerja tidak dikenakan biaya untuk mendaftar, melamar, atau mendapatkan pekerjaan.</p>
                </li>
            </ul>
        </aside>
    </section>
@endsection
