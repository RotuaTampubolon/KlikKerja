{{-- Deretan kartu yang bisa digulir ke samping: usap di HP, tombol panah atau keyboard di laptop. --}}
@props(['title', 'href' => null, 'linkLabel' => 'Lihat semua'])

<section data-rail class="space-y-4">
    <div class="flex items-center justify-between gap-4">
        <h2 class="text-3xl font-semibold tracking-tight">{{ $title }}</h2>
        <div class="flex items-center gap-2">
            @if ($href)
                <a href="{{ $href }}" class="flex min-h-11 whitespace-nowrap items-center px-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $linkLabel }}</a>
            @endif
            {{-- Tombol baru tampil kalau isinya memang lebih lebar dari layar (resources/js/app.js). --}}
            <div data-rail-controls class="hidden gap-2 max-sm:sr-only">
                <button type="button" data-rail-prev aria-label="Geser ke kiri" class="grid size-11 place-items-center rounded-full border border-line bg-surface hover:border-brand disabled:opacity-40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="left" /></button>
                <button type="button" data-rail-next aria-label="Geser ke kanan" class="grid size-11 place-items-center rounded-full border border-line bg-surface hover:border-brand disabled:opacity-40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="right" /></button>
            </div>
        </div>
    </div>
    <ul data-rail-track tabindex="0" aria-label="{{ $title }}" class="-mx-4 flex snap-x scroll-px-4 gap-4 overflow-x-auto px-4 pb-10 pt-1 -mb-7 sm:-mx-6 sm:scroll-px-6 sm:px-6 [scrollbar-width:none] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
        {{ $slot }}
    </ul>
</section>
