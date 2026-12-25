@props([
    'title',
    'description' => null,
])

<header {{ $attributes->class('flex flex-col gap-4 border-b border-line pb-5 sm:flex-row sm:items-end sm:justify-between') }}>
    <div class="max-w-prose">
        <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-3xl">{{ $title }}</h1>
        @if ($description)
            <p class="mt-2 text-base leading-6 text-muted">{{ $description }}</p>
        @endif
    </div>
    @if (trim((string) $slot) !== '')
        <div class="flex flex-wrap gap-2">{{ $slot }}</div>
    @endif
</header>
