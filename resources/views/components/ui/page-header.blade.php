@props([
    'title',
    'description' => null,
])

<header {{ $attributes->class('flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between') }}>
    <div class="max-w-prose">
        <h1 class="text-4xl font-semibold tracking-tight text-ink">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 text-base leading-6 text-muted">{{ $description }}</p>
        @endif
    </div>
    @if (trim((string) $slot) !== '')
        <div class="flex flex-wrap gap-2">{{ $slot }}</div>
    @endif
</header>
