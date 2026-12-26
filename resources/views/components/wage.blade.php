{{-- Label upah kuning, ciri khas KlikKerja: angka terpenting selalu terlihat sama di semua halaman. --}}
@props(['job', 'besar' => false])

<span {{ $attributes->class(['inline-flex flex-wrap items-baseline gap-x-1.5 rounded-control bg-wage text-ink', 'px-2.5 py-1 sm:px-3' => ! $besar, 'px-4 py-2' => $besar]) }}><strong @class(['font-extrabold tracking-tight', 'text-base sm:text-lg' => ! $besar, 'text-3xl' => $besar])>{{ $job->wageLabel() }}</strong> <span @class(['font-medium', 'text-sm' => ! $besar, 'text-base' => $besar])>{{ mb_strtolower($job->wage_unit->label()) }}</span></span>
