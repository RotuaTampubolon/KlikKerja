@props([
    'label',
    'name',
    'id' => null,
    'value' => null,
    'rows' => 4,
    'hint' => null,
    'required' => false,
    'pakaiIsianLama' => true, // false kalau isian yang ditolak milik formulir lain dengan nama kolom yang sama
])

@php
    $textareaId = $id ?? $name;
    $hasError = $pakaiIsianLama && isset($errors) && $errors->has($name);
@endphp

<div class="grid gap-2">
    <label for="{{ $textareaId }}" class="text-base font-medium text-ink">
        {{ $label }}
        @if ($required)
            <span aria-hidden="true" class="text-danger">*</span>
        @endif
    </label>
    <textarea
        id="{{ $textareaId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @if ($required) required @endif
        @if ($hasError) aria-invalid="true" aria-describedby="{{ $textareaId }}-error" @elseif ($hint) aria-describedby="{{ $textareaId }}-hint" @endif
        {{ $attributes->class('min-h-24 w-full rounded-control border border-line bg-surface px-3 py-2 text-base leading-6 text-ink placeholder:text-muted focus-visible:border-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand disabled:cursor-not-allowed disabled:bg-paper') }}
    >{{ $pakaiIsianLama ? old($name, $value) : $value }}</textarea>
    @if ($hint && ! $hasError)
        <p id="{{ $textareaId }}-hint" class="text-sm text-muted">{{ $hint }}</p>
    @endif
    @if ($hasError)
        <p id="{{ $textareaId }}-error" class="text-sm font-medium text-danger">{{ $errors->first($name) }}</p>
    @endif
</div>
