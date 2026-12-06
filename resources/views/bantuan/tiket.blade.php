<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket - KlikKerja</title>
</head>
<body>
    <h1>{{ $ticket->subject }}</h1>
    <p>Status: {{ $ticket->status->label() }}</p>
    <p>Dikirim: {{ $ticket->created_at->diffForHumans() }}</p>
    <p>{!! nl2br(e($ticket->message)) !!}</p>
    <p><a href="{{ route('help.index') }}">Kembali ke Pusat Bantuan</a></p>
</body>
</html>