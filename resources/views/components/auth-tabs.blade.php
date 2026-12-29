{{-- Pilihan Masuk / Daftar yang tampil sebagai judul formulir. Isi 'aktif' dengan nama rute halaman yang sedang dibuka. --}}
@props(['aktif'])

<nav aria-label="Masuk atau daftar" {{ $attributes->class(['flex items-baseline gap-6']) }}>
    @foreach (['login' => 'Masuk', 'register' => 'Daftar'] as $rute => $label)
        <a href="{{ route($rute) }}"{!! $rute === $aktif ? ' aria-current="page"' : '' !!} @class([
            'inline-flex min-h-11 items-center tracking-tight transition-colors focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-brand',
            'border-b-4 border-wage text-3xl font-extrabold text-ink' => $rute === $aktif,
            'text-xl font-medium text-muted hover:text-brand' => $rute !== $aktif,
        ])>{{ $label }}</a>
    @endforeach
</nav>
