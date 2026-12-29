@extends('layouts.publik')

@section('judul', 'Terlalu Banyak Percobaan')

@section('konten')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        <x-ui.page-header
            title="Terlalu banyak percobaan."
            description="Tunggu sekitar satu menit, lalu coba lagi."
        >
            <x-ui.button href="{{ route('beranda') }}">Kembali ke beranda</x-ui.button>
        </x-ui.page-header>
    </section>
@endsection
