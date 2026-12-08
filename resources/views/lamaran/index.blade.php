<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lamaran Saya</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f6f7f9; color: #1f2937; }
        .wrap { max-width: 42rem; margin: 0 auto; padding: 1rem; }
        h1 { font-size: 1.25rem; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: .5rem; }
        ul { list-style: none; margin: 0; padding: 0; }
        li { display: flex; justify-content: space-between; gap: .75rem; padding: .75rem; border-bottom: 1px solid #e5e7eb; }
        li:last-child { border-bottom: 0; }
        .meta { color: #6b7280; font-size: .8rem; margin: .2rem 0 0; }
        .badge { font-size: .75rem; background: #e5e7eb; border-radius: 1rem; padding: .1rem .6rem; align-self: center; white-space: nowrap; }
        .ok { background: #ecfdf5; color: #047857; padding: .5rem .75rem; border-radius: .4rem; font-size: .85rem; }
        .empty { padding: 1.5rem; text-align: center; color: #6b7280; font-size: .9rem; }
        a { color: #2563eb; }
    </style>
</head>
<body>
<div class="wrap">
    <h1>Lamaran Saya</h1>

    @if (session('status'))
        <p class="ok">{{ session('status') }}</p>
    @endif

    <div class="card">
        <ul>
            @forelse ($applications as $application)
                <li>
                    <div>
                        <a href="{{ route('applications.show', $application) }}">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</a>
                        <p class="meta">Dikirim {{ $application->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="badge">{{ $application->status->label() }}</span>
                </li>
            @empty
                <li class="empty">Anda belum melamar lowongan apa pun.</li>
            @endforelse
        </ul>
    </div>

    <div style="margin-top:1rem">{{ $applications->links() }}</div>
</div>
</body>
</html>