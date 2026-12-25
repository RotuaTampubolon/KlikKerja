@props(['variant' => 'neutral'])

@php
    $variantClasses = match ($variant) {
        'success' => 'bg-success-soft text-success',
        'warning' => 'bg-warning-soft text-warning',
        'danger' => 'bg-danger-soft text-danger',
        'info' => 'bg-info-soft text-info',
        'neutral' => 'bg-paper text-muted',
    };
@endphp

<span {{ $attributes->class("inline-flex min-h-7 items-center rounded-control px-2.5 py-1 text-sm font-medium {$variantClasses}") }}>
    {{ $slot }}
</span>
