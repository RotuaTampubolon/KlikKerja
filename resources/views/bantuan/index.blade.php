<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Bantuan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('beranda') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Beranda
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Pusat Bantuan</span>
        </nav>

        <div>
            <h1 class="text-2xl font-bold text-gray-900">Pusat Bantuan</h1>
            <p class="mt-1 text-sm text-gray-600">Kirim tiket bantuan jika Anda mengalami kendala saat menggunakan KlikKerja.</p>
        </div>

        @if (session('status'))
            <div class="flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-800">
                <svg class="h-5 w-5 shrink-0 text-green-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                </svg>
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @auth
            <section class="rounded-xl bg-white p-6 shadow">
                <h2 class="text-lg font-semibold text-gray-900">Kirim tiket bantuan</h2>
                <form method="POST" action="{{ route('support-tickets.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="subject" class="block text-sm font-medium text-gray-800">Subjek</label>
                        <input id="subject" type="text" name="subject" value="{{ old('subject') }}"
                               placeholder="Ringkasan kendala Anda"
                               class="mt-1.5 w-full rounded-lg border border-gray-300 px-3.5 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        @error('subject') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-800">Pesan</label>
                        <textarea id="message" name="message" rows="5"
                                  placeholder="Jelaskan kendala yang Anda alami secara jelas..."
                                  class="mt-1.5 w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm hover:bg-blue-700 transition-colors">
                            Kirim tiket
                        </button>
                    </div>
                </form>
            </section>

            <section class="rounded-xl bg-white p-6 shadow">
                <h2 class="text-lg font-semibold text-gray-900">Tiket saya</h2>
                <ul class="mt-4 divide-y divide-gray-100">
                    @forelse ($tickets as $ticket)
                        <li class="flex items-center justify-between gap-3 py-3">
                            <a href="{{ route('support-tickets.show', $ticket) }}"
                               class="text-sm font-medium text-blue-600 hover:underline">
                                {{ $ticket->subject }}
                            </a>
                            <span class="rounded-full bg-gray-100 px-3 py-0.5 text-xs font-medium text-gray-700">
                                {{ $ticket->status->label() }}
                            </span>
                        </li>
                    @empty
                        <li class="py-6 text-center text-sm text-gray-500">Belum ada tiket.</li>
                    @endforelse
                </ul>
            </section>
        @else
            <section class="rounded-xl bg-white p-6 shadow text-center">
                <p class="text-sm text-gray-600">Silakan masuk terlebih dahulu untuk mengirim tiket bantuan.</p>
                <a href="{{ route('login') }}"
                   class="mt-4 inline-flex rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                    Masuk dengan Google
                </a>
            </section>
        @endauth
    </main>
</body>
</html>