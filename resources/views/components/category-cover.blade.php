{{-- Gambar sampul per kategori (ilustrasi milik proyek, public/images/kategori). Hiasan, jadi alt kosong. --}}
@props(['category' => null, 'flip' => false])

@php
    $tersedia = ['kebersihan', 'konstruksi', 'pertanian', 'kuliner', 'transportasi', 'jasa-rumah-tangga', 'perdagangan', 'lainnya'];
    $slug = in_array($category?->slug, $tersedia, true) ? $category->slug : 'lainnya';
@endphp

<img src="{{ asset("images/kategori/{$slug}.svg") }}" alt="" width="640" height="360" {{ $attributes->class(['shrink-0 object-cover', '-scale-x-100' => $flip]) }}>
