<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Konten - Admin KlikKerja</title>
</head>
<body>
    <h1>Konten</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <p><a href="{{ route('admin.contents.create') }}">Tambah konten</a></p>

    <form method="GET" action="{{ route('admin.contents.index') }}">
        <select name="type">
            <option value="">Semua jenis</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->name }}</option>
            @endforeach
        </select>
        <button type="submit">Filter</button>
    </form>

    <table border="1" cellpadding="6">
        <thead>
            <tr><th>Jenis</th><th>Judul</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($contents as $content)
                <tr>
                    <td>{{ $content->type->name }}</td>
                    <td>{{ $content->title }}</td>
                    <td>{{ $content->sort_order }}</td>
                    <td>{{ $content->is_published ? 'Terbit' : 'Draf' }}</td>
                    <td>
                        <a href="{{ route('admin.contents.edit', $content) }}">Ubah</a>
                        <form method="POST" action="{{ route('admin.contents.destroy', $content) }}"
                              style="display:inline" onsubmit="return confirm('Hapus konten ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada konten.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $contents->links() }}
</body>
</html>