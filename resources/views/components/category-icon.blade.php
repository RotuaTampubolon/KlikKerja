{{-- Kotak berwarna per kategori, supaya jenis pekerjaan dikenali sebelum teksnya dibaca. --}}
@props(['category' => null])

@php
    $slug = $category?->slug;
    $warna = match ($slug) {
        'kebersihan' => 'bg-sky-100 text-sky-800',
        'konstruksi' => 'bg-orange-100 text-orange-800',
        'pertanian' => 'bg-lime-100 text-lime-800',
        'kuliner' => 'bg-rose-100 text-rose-800',
        'transportasi' => 'bg-indigo-100 text-indigo-800',
        'jasa-rumah-tangga' => 'bg-teal-100 text-teal-800',
        'perdagangan' => 'bg-fuchsia-100 text-fuchsia-800',
        default => 'bg-stone-200 text-stone-800',
    };
@endphp

<span {{ $attributes->class("grid size-12 shrink-0 place-items-center rounded-card {$warna}") }}>
    <x-icon :name="$slug ?? 'lainnya'" class="size-6" />
</span>
