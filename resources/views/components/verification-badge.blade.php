@props(['status'])

@php
    $status = $status ?? \App\Enums\VerificationStatus::Unverified;

    $classes = match ($status->value) {
        'verified' => 'bg-success-soft text-success',
        'pending' => 'bg-warning-soft text-warning',
        'rejected' => 'bg-danger-soft text-danger',
        default => 'bg-paper text-muted',
    };
@endphp

<span class="inline-flex min-h-7 items-center rounded-control px-2.5 py-1 text-sm font-medium {{ $classes }}">
    {{ $status->label() }}
</span>