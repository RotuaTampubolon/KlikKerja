@props(['paginator'])

@if ($paginator->hasPages())
    <nav class="border-t border-line pt-4" aria-label="Paginasi">
        {{ $paginator->links() }}
    </nav>
@endif
