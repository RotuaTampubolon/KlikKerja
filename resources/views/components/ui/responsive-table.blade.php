<div {{ $attributes->class('space-y-3') }}>
    <div class="hidden overflow-x-auto rounded-card bg-surface px-5 py-2 shadow-soft sm:block">
        {{ $desktop }}
    </div>
    <div class="space-y-3 sm:hidden">
        {{ $mobile }}
    </div>
</div>
