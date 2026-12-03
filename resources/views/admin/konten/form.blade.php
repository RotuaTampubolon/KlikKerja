<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $content->exists ? 'Ubah' : 'Tambah' }} Konten - Admin KlikKerja</title>
</head>
<body>
    <h1>{{ $content->exists ? 'Ubah' : 'Tambah' }} konten</h1>

    <form method="POST"
          action="{{ $content->exists ? route('admin.contents.update', $content) : route('admin.contents.store') }}">
        @csrf
        @if ($content->exists)
            @method('PUT')
        @endif

        <p>
            <label>Jenis
                <select name="type">
                    @foreach ($types as $type)
                        <option value="{{ $type->value }}"
                            @selected(old('type', $content->type?->value) === $type->value)>{{ $type->name }}</option>
                    @endforeach
                </select>
            </label>
            @error('type') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Judul
                <input type="text" name="title" value="{{ old('title', $content->title) }}">
            </label>
            @error('title') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Isi<br>
                <textarea name="body" rows="8" cols="60">{{ old('body', $content->body) }}</textarea>
            </label>
            @error('body') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>Urutan
                <input type="number" name="sort_order" min="0" value="{{ old('sort_order', $content->sort_order ?? 0) }}">
            </label>
            @error('sort_order') <br><small>{{ $message }}</small> @enderror
        </p>

        <p>
            <label>
                <input type="checkbox" name="is_published" value="1"
                    @checked(session()->hasOldInput() ? old('is_published') : $content->is_published)>
                Terbitkan
            </label>
        </p>

        <button type="submit">Simpan</button>
        <a href="{{ route('admin.contents.index') }}">Batal</a>
    </form>
</body>
</html>