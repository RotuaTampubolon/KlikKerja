@extends('layouts.publik')

@section('judul', 'Halaman Kedaluwarsa')

@section('konten')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        <x-ui.page-header
            title="Halaman ini sudah kedaluwarsa."
            description="Halaman terlalu lama dibiarkan terbuka. Buka lagi halaman sebelumnya, lalu isi ulang formulirnya."
        >
            <x-ui.button href="{{ route('beranda') }}">Kembali ke beranda</x-ui.button>
        </x-ui.page-header>
    </section>
@endsection
