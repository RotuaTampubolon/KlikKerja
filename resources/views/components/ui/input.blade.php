@props([
    'label',
    'name',
    'id' => null,
    'type' => 'text',
    'value' => null,
    'hint' => null,
    'required' => false,
    'pakaiIsianLama' => true, // false kalau isian yang ditolak milik formulir lain dengan nama kolom yang sama
])

@php
    $inputId = $id ?? $name;
    $hasError = $pakaiIsianLama && isset($errors) && $errors->has($name);
@endphp

<div class="grid gap-2">
    <label for="{{ $inputId }}" class="text-base font-medium text-ink">
        {{ $label }}
        @if ($required)
            <span aria-hidden="true" class="text-danger">*</span>
        @endif
    </label>
    <input
        id="{{ $inputId }}"
        name="{{ $name }}"
        type="{{ $type }}"
        value="{{ $type === 'password' ? '' : ($pakaiIsianLama ? old($name, $value) : $value) }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $inputId }}-error" @elseif ($hint) aria-describedby="{{ $inputId }}-hint" @endif
        {{ $attributes->class('min-h-12 w-full rounded-control border border-line bg-surface px-3 py-2 text-base text-ink placeholder:text-muted focus-visible:border-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand disabled:cursor-not-allowed disabled:bg-paper') }}
    >
    @if ($hint && ! $hasError)
        <p id="{{ $inputId }}-hint" class="text-sm text-muted">{{ $hint }}</p>
    @endif
    @if ($hasError)
        <p id="{{ $inputId }}-error" class="text-sm font-medium text-danger">{{ $errors->first($name) }}</p>
    @endif
</div>
