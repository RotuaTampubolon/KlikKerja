{{-- Formulir masuk dengan email + kata sandi. Dipisah agar mudah dipasang di halaman masuk mana pun. --}}
@if (session('status'))
    <x-ui.alert class="mt-4" variant="success">{{ session('status') }}</x-ui.alert>
@endif

<form method="POST" action="{{ route('login.store') }}" class="mt-6 grid gap-4">
    @csrf
    <x-ui.input id="email" name="email" type="email" label="Email" required autocomplete="email" />
    <x-ui.input id="password" name="password" type="password" label="Kata sandi" required autocomplete="current-password" />
    <x-ui.button type="submit" class="w-full">Masuk</x-ui.button>
</form>

<a href="{{ route('password.request') }}" class="mt-2 inline-flex min-h-11 items-center text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lupa kata sandi?</a>

@if (session('unverified'))
    <form method="POST" action="{{ route('verification.send') }}" class="mt-3">
        @csrf
        <input type="hidden" name="email" value="{{ old('email') }}">
        <button type="submit" class="min-h-11 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kirim ulang email verifikasi</button>
    </form>
@endif
