<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f6f7f9; color: #1f2937; }
        .wrap { max-width: 42rem; margin: 0 auto; padding: 1rem; }
        .top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        h1 { font-size: 1.25rem; margin: 0; }
        .link-btn { background: none; border: 0; color: #2563eb; cursor: pointer; font-size: .85rem; padding: 0; }
        .link-btn:hover { text-decoration: underline; }
        .status { background: #ecfdf5; color: #047857; padding: .5rem .75rem; border-radius: .4rem; margin-bottom: .75rem; font-size: .85rem; }
        ul { list-style: none; margin: 0; padding: 0; background: #fff; border: 1px solid #e5e7eb; border-radius: .5rem; }
        li { display: flex; justify-content: space-between; gap: .75rem; padding: .75rem; border-bottom: 1px solid #e5e7eb; }
        li:last-child { border-bottom: 0; }
        li.unread { background: #eff6ff; }
        .msg { margin: 0; font-size: .9rem; }
        .meta { margin: .25rem 0 0; font-size: .75rem; color: #6b7280; }
        .empty { padding: 1.5rem; text-align: center; color: #6b7280; font-size: .9rem; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="top">
        <h1>Notifikasi</h1>
        <div>
            <a href="{{ route('profile.show') }}" class="link-btn">Kembali ke profil</a>
            @if ($notifications->contains(fn ($n) => $n->read_at === null))
                <form method="POST" action="{{ route('notifications.read-all') }}" style="display:inline">
                    @csrf
                    <button class="link-btn">Tandai semua dibaca</button>
                </form>
            @endif
        </div>
    </div>

    @if (session('status'))
        <p class="status">{{ session('status') }}</p>
    @endif

    <ul>
        @forelse ($notifications as $notification)
            <li class="{{ $notification->read_at ? '' : 'unread' }}">
                <div>
                    <p class="msg">{{ $notification->message }}</p>
                    <p class="meta">{{ $notification->created_at->diffForHumans() }}</p>
                    @if (method_exists($notification, 'url') && ($url = $notification->url()))
                        <a href="{{ $url }}" class="link-btn">Lihat detail</a>
                    @endif
                </div>

                @if ($notification->read_at === null)
                    <form method="POST" action="{{ route('notifications.read', $notification) }}">
                        @csrf
                        <button class="link-btn">Tandai dibaca</button>
                    </form>
                @endif
            </li>
        @empty
            <li class="empty">Belum ada notifikasi.</li>
        @endforelse
    </ul>

    <div style="margin-top:1rem">{{ $notifications->links() }}</div>
</div>
</body>
</html>