<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header title="Notifikasi">
            <a href="{{ route('profile.show') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke profil</a>
            @if ($notifications->contains(fn ($n) => $n->read_at === null))
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <x-ui.button type="submit" variant="secondary">Tandai semua dibaca</x-ui.button>
                </form>
            @endif
        </x-ui.page-header>

        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <ul class="divide-y divide-line border-y border-line">
            @forelse ($notifications as $notification)
                <li class="{{ $notification->read_at ? '' : 'bg-info-soft' }} flex flex-col gap-3 px-3 py-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <p class="text-base leading-6">{{ $notification->message }}</p>
                        <p class="mt-1 text-sm text-muted">{{ $notification->created_at->diffForHumans() }}</p>
                        @if (method_exists($notification, 'url') && ($url = $notification->url()))
                            <a href="{{ $url }}" class="mt-2 inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat detail</a>
                        @endif
                    </div>

                    @if ($notification->read_at === null)
                        <form method="POST" action="{{ route('notifications.read', $notification) }}">
                            @csrf
                            <button type="submit" class="min-h-11 rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Tandai dibaca</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="py-5">
                    <x-ui.empty-state title="Belum ada notifikasi." />
                </li>
            @endforelse
        </ul>

        <x-ui.pagination :paginator="$notifications" />
    </main>
</body>
</html>
