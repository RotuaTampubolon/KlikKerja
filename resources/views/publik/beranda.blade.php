@extends('layouts.publik')

@php($tautan = 'font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand')

@section('konten')
    {{-- Di HP pencarian tampil sebelum gambar, supaya tombolnya terlihat tanpa menggulir. --}}
    <section class="border-b border-line bg-surface">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 sm:px-6 sm:py-10 md:grid-cols-[minmax(0,1.2fr)_minmax(0,1fr)] md:items-center md:gap-x-10">
            <div>
                <h1 class="text-4xl font-extrabold leading-[1.12] sm:text-5xl">Cari kerja harian di dekat rumah Anda</h1>
                <p class="mt-4 max-w-[48ch] text-lg leading-7 text-muted">KlikKerja mempertemukan pencari kerja harian dengan perorangan atau usaha yang membutuhkan tenaga kerja. Upah, jadwal, dan wilayah kerja tercantum di setiap lowongan, dan melamar tidak dikenakan biaya. Setelah lamaran diterima, kedua pihak dapat berkomunikasi melalui WhatsApp.</p>
            </div>

            <div class="md:col-span-2 md:row-start-2">
                <form method="GET" action="{{ route('job-postings.public.index') }}" role="search" class="grid gap-4 rounded-card border border-line bg-surface p-4 shadow-soft sm:grid-cols-2 sm:p-5 lg:grid-cols-[minmax(0,1.6fr)_repeat(2,minmax(0,1fr))_auto] lg:items-end">
                    <x-ui.input id="q" name="q" type="text" label="Kata kunci" placeholder="Contoh: pegawai warung" />
                    <x-ui.select id="region" name="region" label="Wilayah">
                        <option value="">Semua wilayah</option>
                        @foreach ($provinces as $province)
                            <optgroup label="{{ $province->name }}">
                                <option value="{{ $province->id }}">Semua {{ $province->name }}</option>
                                @foreach ($province->children as $region)
                                    <option value="{{ $region->id }}">{{ $region->name }}</option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </x-ui.select>
                    <x-ui.select id="category" name="category" label="Kategori">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </x-ui.select>
                    <x-ui.button type="submit" class="min-h-12 gap-2 max-lg:self-end"><x-icon name="search" />Cari lowongan</x-ui.button>
                </form>

                <p class="mt-4 text-base text-muted">
                    Mau melamar atau memasang lowongan?
                    <a href="{{ route('login') }}" class="{{ $tautan }}">Masuk</a> atau
                    <a href="{{ route('register') }}" class="{{ $tautan }}">daftar dengan email</a>.
                    Baru pertama kali menggunakan KlikKerja?
                    <a href="{{ route('cara-kerja') }}" class="{{ $tautan }}">Baca cara kerjanya</a>.
                </p>
            </div>

            <img src="{{ asset('images/beranda-animasi.svg') }}" alt="" width="750" height="500" fetchpriority="high" class="mx-auto max-h-44 w-full object-contain md:col-start-2 md:row-start-1 md:max-h-80">
        </div>
    </section>

    <div class="mx-auto max-w-6xl space-y-10 px-4 py-8 sm:px-6 sm:py-10">
        @include('publik._pengumuman')

        <section>
            <div class="flex items-center justify-between gap-4">
                <h2 class="text-2xl font-bold">Lowongan terbaru</h2>
                @if ($latestJobs->isNotEmpty())
                    <a href="{{ route('job-postings.public.index') }}" class="flex min-h-11 items-center whitespace-nowrap px-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat semua</a>
                @endif
            </div>

            @if ($latestJobs->isEmpty())
                <p class="mt-3 text-base leading-6 text-muted">
                    Belum ada lowongan yang dibuka saat ini. Butuh tenaga kerja?
                    <a href="{{ route('register') }}" class="{{ $tautan }}">Pasang lowongan pertama</a>.
                </p>
            @else
                <ul class="mt-3 space-y-3">
                    @foreach ($latestJobs as $job)
                        <li><x-job-card :job="$job" /></li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
