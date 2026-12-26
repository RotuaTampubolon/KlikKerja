{{-- Pilihan Masuk / Daftar di atas formulir. Isi 'aktif' dengan nama rute halaman yang sedang dibuka. --}}
@props(['aktif'])

<nav aria-label="Masuk atau daftar" {{ $attributes->class(['grid grid-cols-2 gap-1 rounded-control bg-brand-soft p-1']) }}>
    @foreach (['login' => 'Masuk', 'register' => 'Daftar'] as $rute => $label)
        <a href="{{ route($rute) }}"{!! $rute === $aktif ? ' aria-current="page"' : '' !!} @class([
            'flex min-h-11 items-center justify-center rounded-lg text-base font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand',
            'bg-surface text-ink shadow-soft' => $rute === $aktif,
            'text-brand-strong hover:bg-surface/60' => $rute !== $aktif,
        ])>{{ $label }}</a>
    @endforeach
</nav>
