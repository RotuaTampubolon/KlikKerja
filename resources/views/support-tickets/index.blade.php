
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Bantuan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('help.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                Pusat Bantuan
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Tiket Bantuan Saya</span>
        </nav>

        <h1 class="text-2xl font-bold text-gray-900">Tiket Bantuan Saya</h1>

        <div class="space-y-4">
            @forelse ($tickets as $ticket)
                <article class="rounded-xl bg-white p-5 shadow">
                    <div class="flex flex-wrap items-start justify-between gap-2">
                        <h3 class="text-base font-semibold text-gray-900">{{ $ticket->subject }}</h3>
                        <span class="rounded-full bg-gray-100 px-3 py-0.5 text-xs font-medium text-gray-700">
                            {{ $ticket->status->value ?? $ticket->status }}
                        </span>
                    </div>
                    <p class="mt-2 text-sm text-gray-600 line-clamp-3">{{ $ticket->message }}</p>
                    <div class="mt-4">
                        <a href="{{ route('support-tickets.show', $ticket->id) }}"
                           class="inline-flex rounded-lg border border-gray-300 bg-white px-3.5 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            Lihat Detail
                        </a>
                    </div>
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center text-sm text-gray-500">
                    Belum ada tiket bantuan.
                </div>
            @endforelse
        </div>
    </main>
</body>
</html>
