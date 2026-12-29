@props([
    'title',
    'description' => null,
])

<section {{ $attributes->class('rounded-card border border-dashed border-line bg-surface px-5 py-8 text-center') }}>
    <h2 class="text-lg font-semibold text-ink">{{ $title }}</h2>
    @if ($description)
        <p class="mx-auto mt-2 max-w-prose text-base leading-6 text-muted">{{ $description }}</p>
    @endif
    @if (trim((string) $slot) !== '')
        <div class="mt-4">{{ $slot }}</div>
    @endif
</section>
