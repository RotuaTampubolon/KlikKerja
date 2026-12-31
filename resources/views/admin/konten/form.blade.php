<x-admin-layout :title="$content->exists ? 'Ubah Konten' : 'Tambah Konten'">
    <section class="max-w-3xl">
        <x-ui.page-header :title="($content->exists ? 'Ubah' : 'Tambah').' konten'">
            <a href="{{ route('admin.contents.index') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Batal</a>
        </x-ui.page-header>

        <form method="POST"
              action="{{ $content->exists ? route('admin.contents.update', $content) : route('admin.contents.store') }}"
              class="mt-5 grid gap-5 rounded-card border border-line bg-surface p-5 shadow-soft">
            @csrf
            @if ($content->exists)
                @method('PUT')
            @endif

            <x-ui.select id="type" name="type" label="Jenis" required>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(old('type', $content->type?->value) === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </x-ui.select>

            <x-ui.input
                id="title"
                name="title"
                type="text"
                label="Judul"
                :value="$content->title"
                required
            />

            <x-ui.textarea
                id="body"
                name="body"
                label="Isi"
                :value="$content->body"
                rows="8"
                required
            />

            <x-ui.input
                id="sort_order"
                name="sort_order"
                type="number"
                label="Urutan"
                :value="$content->sort_order ?? 0"
                min="0"
            />

            <label class="flex min-h-11 cursor-pointer items-center gap-3 text-base font-medium">
                <input type="checkbox" name="is_published" value="1"
                    class="h-5 w-5 shrink-0 accent-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"
                    @checked(session()->hasOldInput() ? old('is_published') : $content->is_published)>
                Terbitkan
            </label>

            <x-ui.button type="submit" class="w-full sm:w-fit">Simpan</x-ui.button>
        </form>
    </section>
</x-admin-layout>
