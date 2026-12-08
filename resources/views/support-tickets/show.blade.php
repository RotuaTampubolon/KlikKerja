
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Tiket - KlikKerja</title>
</head>
<body>
    <h1>Detail Tiket Bantuan</h1>

    <h3>{{ $supportTicket->subject }}</h3>

    <p>{{ $supportTicket->message }}</p>

    <p>
        Status:
        {{ $supportTicket->status->value ?? $supportTicket->status }}
    </p>

    <a href="{{ route('support-tickets.index') }}">
        Kembali ke Daftar Tiket
    </a>
</body>
</html>
