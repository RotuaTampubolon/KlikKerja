<x-app-layout> {{-- ASUMSI: sesuaikan dengan layout yang dipakai Anggota 1 --}}
    <div class="mx-auto max-w-2xl p-4">
        <div class="mb-4 flex items-center justify-between">
            <h1 class="text-xl font-semibold">Notifikasi</h1>

            @if ($notifications->contains(fn ($n) => $n->read_at === null))
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button class="text-sm text-blue-600 hover:underline">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        @if (session('status'))
            <p class="mb-3 rounded bg-green-50 p-2 text-sm text-green-700">{{ session('status') }}</p>
        @endif

        <ul class="divide-y rounded border">
            @forelse ($notifications as $notification)
                <li class="flex items-start justify-between gap-3 p-3 {{ $notification->read_at ? '' : 'bg-blue-50' }}">
                    <div>
                        <p class="text-sm">{{ $notification->message }}</p>
                        <p class="mt-1 text-xs text-gray-500">{{ $notification->created_at->diffForHumans() }}</p>
                        @if ($url = $notification->url())
                            <a href="{{ $url }}" class="mt-1 inline-block text-xs text-blue-600 hover:underline">Lihat detail</a>
                        @endif
                    </div>

                    @if ($notification->read_at === null)
                        <form method="POST" action="{{ route('notifications.read', $notification) }}">
                            @csrf
                            <button class="shrink-0 text-xs text-gray-600 hover:underline">Tandai dibaca</button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="p-6 text-center text-sm text-gray-500">Belum ada notifikasi.</li>
            @endforelse
        </ul>

        <div class="mt-4">{{ $notifications->links() }}</div>
    </div>
</x-app-layout>