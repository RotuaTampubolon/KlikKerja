{{-- Formulir masuk dengan email + kata sandi. Dipisah agar mudah dipasang di halaman masuk mana pun. --}}
@if (session('status'))
    <p class="mt-4 rounded-lg bg-green-50 p-3 text-left text-sm text-green-800" role="status">{{ session('status') }}</p>
@endif

<form method="POST" action="{{ route('login.store') }}" class="mt-4 space-y-4 text-left">
    @csrf
    <div>
        <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email"
               class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Kata sandi</label>
        <input id="password" name="password" type="password" required autocomplete="current-password"
               class="mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>
    <button type="submit"
            class="w-full rounded-lg bg-gray-900 px-4 py-2 font-medium text-white hover:bg-gray-700">
        Masuk
    </button>
</form>

@if (session('unverified'))
    <form method="POST" action="{{ route('verification.send') }}" class="mt-3 text-left">
        @csrf
        <input type="hidden" name="email" value="{{ old('email') }}">
        <button type="submit" class="text-sm font-medium text-blue-600 hover:underline">
            Kirim ulang email verifikasi
        </button>
    </form>
@endif
