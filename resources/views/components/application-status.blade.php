@props(['status'])

@php
    $varian = match ($status) {
        \App\Enums\ApplicationStatus::Accepted => 'success',
        \App\Enums\ApplicationStatus::Rejected => 'danger',
        \App\Enums\ApplicationStatus::Seen => 'info',
        default => 'neutral',
    };
@endphp

<x-ui.badge :variant="$varian" {{ $attributes }}>{{ $status->label() }}</x-ui.badge>
