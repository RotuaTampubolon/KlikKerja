<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lamaran</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; background: #f6f7f9; color: #1f2937; }
        .wrap { max-width: 42rem; margin: 0 auto; padding: 1rem; }
        .card { background: #fff; border: 1px solid #e5e7eb; border-radius: .5rem; padding: 1rem; }
        .badge { font-size: .75rem; background: #e5e7eb; border-radius: 1rem; padding: .1rem .6rem; }
        .meta { color: #6b7280; font-size: .8rem; }
        .note { background: #fffbeb; color: #92400e; padding: .5rem .75rem; border-radius: .4rem; font-size: .85rem; }
        a { color: #2563eb; }
    </style>
</head>
<body>
<div class="wrap">
    <p><a href="{{ route('applications.index') }}">&larr; Kembali ke daftar lamaran</a></p>

    <div class="card">
        <h1 style="font-size:1.15rem;margin-top:0">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</h1>
        <p class="meta">
            <span class="badge">{{ $application->status->label() }}</span>
            &middot; dikirim {{ $application->created_at->diffForHumans() }}
        </p>

        @if ($application->status === \App\Enums\ApplicationStatus::Accepted)
            <p><a href="{{ route('applications.contact.seeker', $application) }}">Lihat kontak Pemberi Kerja</a></p>
        @else
            <p class="note">Kontak Pemberi Kerja baru bisa dibuka setelah lamaran Anda diterima.</p>
        @endif
    </div>
</div>
</body>
</html>