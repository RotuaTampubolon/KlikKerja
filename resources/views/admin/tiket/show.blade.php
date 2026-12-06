<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $ticket->subject }} - Admin KlikKerja</title>
</head>
<body>
    <h1>{{ $ticket->subject }}</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <p>Pengirim: {{ $ticket->user?->name }}</p>
    <p>Dikirim: {{ $ticket->created_at->diffForHumans() }}</p>
    <p>{!! nl2br(e($ticket->message)) !!}</p>

    <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}">
        @csrf
        @method('PATCH')

        <p>
            <label>Status
                <select name="status">
                    @foreach ($statuses as $status)
                        <option value="{{ $status->value }}"
                            @selected(old('status', $ticket->status->value) === $status->value)>{{ $status->label() }}</option>
                    @endforeach
                </select>
            </label>
            @error('status') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Ditugaskan ke
                <select name="assigned_to">
                    <option value="">Belum ditugaskan</option>
                    @foreach ($admins as $admin)
                        <option value="{{ $admin->id }}"
                            @selected((string) old('assigned_to', $ticket->assigned_to) === (string) $admin->id)>{{ $admin->name }}</option>
                    @endforeach
                </select>
            </label>
            @error('assigned_to') <br><small>{{ $message }}</small> @enderror
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.tickets.index') }}">Kembali</a>
    </form>
</body>
</html>