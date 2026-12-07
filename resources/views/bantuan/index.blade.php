<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pusat Bantuan - KlikKerja</title>
</head>
<body>
    <h1>Pusat Bantuan</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @auth
        <h2>Kirim tiket bantuan</h2>
        <form method="POST" action="{{ route('support-tickets.store') }}">
            @csrf
            <p>
                <label>Subjek
                    <input type="text" name="subject" value="{{ old('subject') }}">
                </label>
                @error('subject') <br><small>{{ $message }}</small> @enderror
            </p>
            <p>
                <label>Pesan<br>
                    <textarea name="message" rows="6" cols="60">{{ old('message') }}</textarea>
                </label>
                @error('message') <br><small>{{ $message }}</small> @enderror
            </p>
            <button type="submit">Kirim tiket</button>
        </form>

        <h2>Tiket saya</h2>
        <ul>
            @forelse ($tickets as $ticket)
                <li>
                    <a href="{{ route('support-tickets.show', $ticket) }}">{{ $ticket->subject }}</a>
                    ({{ $ticket->status->label() }})
                </li>
            @empty
                <li>Belum ada tiket.</li>
            @endforelse
        </ul>
    @else
        <p><a href="{{ route('login') }}">Masuk</a> untuk mengirim tiket bantuan.</p>
    @endauth
</body>
</html>