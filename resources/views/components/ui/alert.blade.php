@props([
    'variant' => 'info',
    'title' => null,
])

@php
    $variantClasses = match ($variant) {
        'success' => 'border-success/30 bg-success-soft text-success',
        'warning' => 'border-warning/30 bg-warning-soft text-warning',
        'danger' => 'border-danger/30 bg-danger-soft text-danger',
        'info' => 'border-info/30 bg-info-soft text-info',
    };
@endphp

<div
    {{ $attributes->class("rounded-control border p-4 text-base {$variantClasses}") }}
    role="{{ $variant === 'danger' ? 'alert' : 'status' }}"
    aria-live="{{ $variant === 'danger' ? 'assertive' : 'polite' }}"
>
    @if ($title)
        <p class="mb-1 font-semibold">{{ $title }}</p>
    @endif
    {{ $slot }}
</div>
