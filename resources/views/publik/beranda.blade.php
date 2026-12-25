@extends('layouts.publik')

@section('konten')
    <section class="bg-brand-strong text-surface">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)] lg:items-center">
            <div>
                <h1 class="max-w-[16ch] text-4xl font-extrabold leading-[1.1] tracking-tight sm:text-5xl">Kerja dekat rumah, upahnya jelas dari awal.</h1>
                <p class="mt-5 max-w-prose text-lg leading-7">
                    KlikKerja mempertemukan pencari kerja dengan warung, rumah tangga, dan usaha kecil yang membutuhkan tenaga.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center rounded-control bg-wage px-5 text-base font-bold text-ink hover:brightness-95 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface">Masuk dengan Google</a>
                    <a href="{{ route('register') }}" class="inline-flex min-h-12 items-center rounded-control border border-surface px-5 text-base font-bold hover:bg-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface">Daftar dengan email</a>
                </div>
                <a href="{{ route('job-postings.public.index') }}" class="mt-4 inline-flex min-h-11 items-center text-base font-semibold underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface">Lihat lowongan</a>
            </div>

            <ul class="grid grid-cols-2 gap-3" aria-label="Jenis pekerjaan">
                @foreach (['kebersihan' => 'Bersih rumah', 'konstruksi' => 'Tukang bangunan', 'kuliner' => 'Pegawai warung', 'pertanian' => 'Buruh tani', 'transportasi' => 'Antar barang', 'perdagangan' => 'Penjaga toko'] as $slug => $label)
                    <li class="flex flex-col gap-3 rounded-card bg-surface p-4 font-bold text-ink">
                        <x-category-icon :category="new \App\Models\Category(['slug' => $slug])" />{{ $label }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <div class="mx-auto max-w-6xl space-y-10 px-4 py-10 sm:px-6 sm:py-14">
        @include('publik._pengumuman')

        <section>
            <h2 class="text-2xl font-bold tracking-tight">Yang kami jaga untuk Anda</h2>
            <ul class="mt-6 grid gap-8 md:grid-cols-3">
                @foreach ([
                    ['shield', 'Pengguna terverifikasi', 'Nomor WhatsApp dan identitas diperiksa Admin sebelum seseorang bisa melamar atau memasang lowongan.'],
                    ['user', 'Kontak dibuka setelah diterima', 'Nomor WhatsApp dan alamat kerja baru terlihat setelah lamaran diterima.'],
                    ['wallet', 'Tanpa biaya bagi pencari kerja', 'Mendaftar, melamar, dan mendapatkan pekerjaan tidak dipungut biaya.'],
                ] as [$ikon, $judul, $isi])
                    <li>
                        <x-icon :name="$ikon" class="size-8 text-brand" />
                        <h3 class="mt-3 text-lg font-bold">{{ $judul }}</h3>
                        <p class="mt-1 text-base leading-6 text-muted">{{ $isi }}</p>
                    </li>
                @endforeach
            </ul>
            <x-ui.button href="{{ route('cara-kerja') }}" variant="secondary" class="mt-8">Lihat cara kerjanya</x-ui.button>
        </section>
    </div>
@endsection
