@props([
    'label',
    'id',
    'name' => null,
    'required' => false,
    'disabled' => false,
])

@php
    $hasError = $name ? $errors->has($name) : false;
@endphp

<div class="grid gap-2">
    <label for="{{ $id }}" class="text-base font-medium text-ink">{{ $label }}</label>
    <select
        id="{{ $id }}"
        @if ($name) name="{{ $name }}" @endif
        @if ($required) required @endif
        @if ($disabled) disabled @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $id }}-error" @endif
        {{ $attributes->class('min-h-11 w-full rounded-control border border-line bg-surface px-3 py-2 text-base text-ink focus-visible:border-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand disabled:cursor-not-allowed disabled:bg-paper') }}
    >
        {{ $slot }}
    </select>
    @error($name)
        <p id="{{ $id }}-error" class="text-sm font-medium text-danger">{{ $message }}</p>
    @enderror
</div>
