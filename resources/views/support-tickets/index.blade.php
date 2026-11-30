
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Bantuan - KlikKerja</title>
</head>
<body>
    <h1>Tiket Bantuan Saya</h1>

    @forelse ($tickets as $ticket)
        <div>
            <h3>{{ $ticket->subject }}</h3>
            <p>{{ $ticket->message }}</p>
            <p>Status: {{ $ticket->status->value ?? $ticket->status }}</p>

            <a href="{{ route('support-tickets.show', $ticket->id) }}">
                Lihat Detail
            </a>
        </div>
        <hr>
    @empty
        <p>Belum ada tiket bantuan.</p>
    @endforelse
</body>
</html>
