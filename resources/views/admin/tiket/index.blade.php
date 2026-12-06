<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Tiket - Admin KlikKerja</title>
</head>
<body>
    <h1>Tiket bantuan</h1>

    <form method="GET" action="{{ route('admin.tickets.index') }}">
        <select name="status">
            <option value="">Semua status</option>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <table border="1" cellpadding="6">
        <thead>
            <tr><th>Pengirim</th><th>Subjek</th><th>Status</th><th>Ditugaskan</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->user?->name }}</td>
                    <td>{{ $ticket->subject }}</td>
                    <td>{{ $ticket->status->label() }}</td>
                    <td>{{ $ticket->assignedAdmin?->name ?? '-' }}</td>
                    <td><a href="{{ route('admin.tickets.show', $ticket) }}">Lihat</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada tiket.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $tickets->links() }}
</body>
</html>