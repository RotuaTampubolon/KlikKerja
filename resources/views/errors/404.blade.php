@extends('layouts.publik')

@section('judul', 'Halaman Tidak Ditemukan')

@section('konten')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        <x-ui.page-header
            title="Halaman tidak ditemukan."
            description="Alamat mungkin berubah atau halaman sudah tidak tersedia. Anda bisa mencari lowongan yang masih aktif."
        >
            <x-ui.button href="{{ route('beranda') }}" variant="secondary">Beranda</x-ui.button>
            <x-ui.button href="{{ route('job-postings.public.index') }}">Lihat lowongan</x-ui.button>
        </x-ui.page-header>
    </section>
@endsection
