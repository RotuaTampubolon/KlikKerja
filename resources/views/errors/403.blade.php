@extends('layouts.publik')

@section('judul', 'Akses Ditolak')

@section('konten')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        <x-ui.page-header
            title="Anda tidak memiliki izin untuk membuka halaman ini."
            description="Jika Anda merasa ini keliru, kembali ke beranda dan pastikan Anda masuk dengan akun yang tepat."
        >
            <x-ui.button href="{{ route('beranda') }}">Kembali ke beranda</x-ui.button>
        </x-ui.page-header>
    </section>
@endsection
