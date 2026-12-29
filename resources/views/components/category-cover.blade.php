{{-- Gambar per kategori: ilustrasi Storyset di public/images/kategori (sumber di footer dan README). Hiasan, jadi alt kosong. --}}
@props(['category' => null])

@php
    $tersedia = ['kebersihan', 'konstruksi', 'pertanian', 'kuliner', 'transportasi', 'jasa-rumah-tangga', 'perdagangan', 'lainnya'];
    $slug = in_array($category?->slug, $tersedia, true) ? $category->slug : 'lainnya';
@endphp

<img src="{{ asset("images/kategori/{$slug}.svg") }}" alt="" width="600" height="400" {{ $attributes->class(['shrink-0 bg-paper object-contain']) }}>
