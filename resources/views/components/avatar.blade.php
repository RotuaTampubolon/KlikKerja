{{-- Foto akun, atau huruf depan nama kalau belum punya foto. --}}
@props(['user'])

@if ($user?->avatar_url)
    <img src="{{ $user->avatar_url }}" alt="" referrerpolicy="no-referrer" {{ $attributes->class('size-12 shrink-0 rounded-full object-cover') }}>
@else
    <span aria-hidden="true" {{ $attributes->class('grid size-12 shrink-0 place-items-center rounded-full bg-brand text-lg font-bold text-surface') }}>{{ mb_strtoupper(mb_substr($user?->name ?? '?', 0, 1)) }}</span>
@endif
