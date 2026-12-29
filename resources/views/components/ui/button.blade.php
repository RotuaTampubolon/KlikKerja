@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'disabled' => false,
])

@php
    $variantClasses = match ($variant) {
        'primary' => 'border border-brand bg-brand text-surface hover:border-brand-strong hover:bg-brand-strong',
        'secondary' => 'border border-brand/35 bg-surface text-brand-strong hover:border-brand hover:bg-brand-soft',
        'danger' => 'border border-danger bg-danger text-surface hover:bg-danger/90',
    };

    $classes = "inline-flex min-h-11 items-center justify-center rounded-control px-5 py-2 text-base font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand disabled:pointer-events-none disabled:opacity-50 {$variantClasses}";
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" @disabled($disabled) {{ $attributes->class($classes) }}>
        {{ $slot }}
    </button>
@endif
