<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Notifikasi - KlikKerja</title>
</head>
<body>
    <h1>Notifikasi</h1>

    <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
        @csrf
        <button type="submit">Tandai semua dibaca</button>
    </form>

    @forelse ($notifications as $notification)
        <div>
            <p>
                @if ($notification->read_at === null)
                    <strong>{{ $notification->message }}</strong>
                @else
                    {{ $notification->message }}
                @endif
            </p>
            <small>{{ $notification->created_at->diffForHumans() }}</small>

            @if ($notification->read_at === null)
                <form method="POST" action="{{ route('notifikasi.baca', $notification) }}">
                    @csrf
                    <button type="submit">Tandai dibaca</button>
                </form>
            @endif
        </div>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse

    {{ $notifications->links() }}
</body>
</html>