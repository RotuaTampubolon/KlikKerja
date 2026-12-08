<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('profile.show') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Kembali ke Profil
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('profile.show') }}" class="hover:text-gray-700">Profil</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Notifikasi</span>
        </nav>

        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-2xl font-bold text-gray-900">Notifikasi</h1>
            @if ($notifications->contains(fn ($n) => $n->read_at === null))
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button class="rounded-lg border border-gray-300 bg-white px-3.5 py-1.5 text-xs sm:text-sm font-medium text-blue-600 hover:bg-blue-50 transition-colors">
                        Tandai semua dibaca
                    </button>
                </form>
            @endif
        </div>

        @if (session('status'))
            <div class="flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-800">
                <svg class="h-5 w-5 shrink-0 text-green-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                </svg>
                <p>{{ session('status') }}</p>
            </div>
        @endif

        <section class="overflow-hidden rounded-xl bg-white shadow">
            <ul class="divide-y divide-gray-100">
                @forelse ($notifications as $notification)
                    <li class="flex flex-col gap-3 p-4 sm:flex-row sm:items-start sm:justify-between {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/70' }}">
                        <div class="space-y-1">
                            <p class="text-sm {{ $notification->read_at ? 'text-gray-700' : 'font-medium text-gray-900' }}">{{ $notification->message }}</p>
                            <p class="text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                            @if (method_exists($notification, 'url') && ($url = $notification->url()))
                                <a href="{{ $url }}" class="inline-block pt-1 text-xs font-medium text-blue-600 hover:underline">Lihat detail &rarr;</a>
                            @endif
                        </div>

                        @if ($notification->read_at === null)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}" class="shrink-0">
                                @csrf
                                <button class="rounded-lg border border-blue-200 bg-white px-3 py-1 text-xs font-medium text-blue-600 hover:bg-blue-50 transition-colors">
                                    Tandai dibaca
                                </button>
                            </form>
                        @endif
                    </li>
                @empty
                    <li class="p-10 text-center text-sm text-gray-500">Belum ada notifikasi.</li>
                @endforelse
            </ul>
        </section>

        <div>{{ $notifications->links() }}</div>
    </main>
</body>
</html>