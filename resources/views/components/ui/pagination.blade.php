@props(['paginator'])

@php($tombol = 'inline-flex min-h-11 items-center gap-1 rounded-full border border-line px-4 text-base font-semibold')

@if ($paginator->hasPages())
    <nav {{ $attributes->class('flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4') }} aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" class="{{ $tombol }} text-muted opacity-50">Sebelumnya</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="{{ $tombol }} bg-surface text-brand-strong hover:border-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Sebelumnya</a>
        @endif

        <p class="text-base text-muted max-sm:order-last max-sm:w-full max-sm:text-center">Halaman <strong class="text-ink">{{ $paginator->currentPage() }}</strong> dari {{ $paginator->lastPage() }}</p>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="{{ $tombol }} bg-surface text-brand-strong hover:border-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Berikutnya</a>
        @else
            <span aria-disabled="true" class="{{ $tombol }} text-muted opacity-50">Berikutnya</span>
        @endif
    </nav>
@endif
