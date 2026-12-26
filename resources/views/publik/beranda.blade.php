@extends('layouts.publik')

@section('konten')
    <section class="bg-surface">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,1fr)] lg:items-center lg:gap-14">
            <div>
                <h1 class="text-5xl font-semibold leading-[1.05] tracking-tight sm:text-6xl">Kerja dekat rumah, upahnya jelas dari awal.</h1>
                <p class="mt-5 max-w-[46ch] text-lg leading-7 text-muted">
                    KlikKerja mempertemukan pencari kerja dengan warung, rumah tangga, dan usaha kecil yang membutuhkan tenaga.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-ui.button href="{{ route('login') }}" class="min-h-12 px-6">Masuk dengan Google</x-ui.button>
                    <x-ui.button href="{{ route('register') }}" variant="secondary" class="min-h-12 px-6">Daftar dengan email</x-ui.button>
                </div>
                <a href="{{ route('job-postings.public.index') }}" class="mt-4 inline-flex min-h-11 items-center gap-1 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat lowongan dulu<x-icon name="right" class="size-4" /></a>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-4" aria-hidden="true">
                @foreach (['perdagangan' => 'col-span-2 aspect-[2/1]', 'konstruksi' => 'aspect-[4/3]', 'kuliner' => 'aspect-[4/3]'] as $slug => $ukuran)
                    <x-category-cover :category="new \App\Models\Category(['slug' => $slug])" class="w-full rounded-card {{ $ukuran }}" />
                @endforeach
            </div>
        </div>
    </section>

    <div class="mx-auto max-w-6xl space-y-14 px-4 py-12 sm:px-6 sm:py-16">
        @include('publik._pengumuman')

        @include('publik._kategori')

        <section>
            <h2 class="text-3xl font-semibold tracking-tight">Yang kami jaga untuk Anda</h2>
            <ul class="mt-6 grid gap-8 md:grid-cols-3">
                @foreach ([
                    ['shield', 'Pengguna terverifikasi', 'Nomor WhatsApp dan identitas diperiksa Admin sebelum seseorang bisa melamar atau memasang lowongan.'],
                    ['user', 'Kontak dibuka setelah diterima', 'Nomor WhatsApp dan alamat kerja baru terlihat setelah lamaran diterima.'],
                    ['wallet', 'Tanpa biaya bagi pencari kerja', 'Mendaftar, melamar, dan mendapatkan pekerjaan tidak dipungut biaya.'],
                ] as [$ikon, $judul, $isi])
                    <li class="border-t-2 border-brand pt-5">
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
