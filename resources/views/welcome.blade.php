@extends('layouts.publik')

@section('judul', 'Selamat Datang')

@section('konten')
    <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 sm:py-16">
        <x-ui.page-header
            title="Pekerjaan informal, langkah yang lebih jelas"
            description="KlikKerja mempertemukan pencari kerja dengan pemberi kerja untuk pekerjaan informal di Indonesia."
        >
            <x-ui.button href="{{ route('job-postings.public.index') }}">Lihat lowongan</x-ui.button>
            <x-ui.button href="{{ route('cara-kerja') }}" variant="secondary">Cara kerja</x-ui.button>
        </x-ui.page-header>
    </section>
@endsection
