<form method="POST" action="{{ route('register.store') }}" class="mt-6 grid gap-5">
    @csrf

    <x-ui.input
        id="name"
        name="name"
        label="Nama"
        type="text"
        required
        autocomplete="name"
    />

    <x-ui.input
        id="email"
        name="email"
        label="Email"
        type="email"
        required
        autocomplete="email"
    />

    <x-ui.input
        id="password"
        name="password"
        label="Kata sandi"
        type="password"
        hint="Minimal 8 karakter."
        required
        autocomplete="new-password"
    />

    <x-ui.input
        id="password_confirmation"
        name="password_confirmation"
        label="Ulangi kata sandi"
        type="password"
        required
        autocomplete="new-password"
    />

    <x-ui.button type="submit" class="w-full">Daftar</x-ui.button>
</form>
