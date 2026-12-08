<x-admin-layout :title="($content->exists ? 'Ubah' : 'Tambah') . ' Konten'">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('admin.contents.index') }}" class="hover:text-gray-700">Konten</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">{{ $content->exists ? 'Ubah' : 'Tambah' }} Konten</span>
    </nav>

    <section class="rounded-xl bg-white p-6 shadow sm:p-8">
        <h1 class="text-xl font-bold text-gray-900">{{ $content->exists ? 'Ubah' : 'Tambah' }} konten</h1>

        <form method="POST"
              action="{{ $content->exists ? route('admin.contents.update', $content) : route('admin.contents.store') }}"
              class="mt-6 space-y-5">
            @csrf
            @if ($content->exists)
                @method('PUT')
            @endif

            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-800">Jenis</label>
                    <select id="type" name="type"
                            class="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        @foreach ($types as $type)
                            <option value="{{ $type->value }}"
                                @selected(old('type', $content->type?->value) === $type->value)>{{ $type->name }}</option>
                        @endforeach
                    </select>
                    @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-800">Urutan</label>
                    <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $content->sort_order ?? 0) }}"
                           class="mt-1.5 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                    @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="title" class="block text-sm font-medium text-gray-800">Judul</label>
                <input id="title" type="text" name="title" value="{{ old('title', $content->title) }}"
                       class="mt-1.5 w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="body" class="block text-sm font-medium text-gray-800">Isi</label>
                <textarea id="body" name="body" rows="8"
                          class="mt-1.5 w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">{{ old('body', $content->body) }}</textarea>
                @error('body') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <label class="inline-flex cursor-pointer items-center gap-2.5 text-sm text-gray-700">
                <input type="checkbox" name="is_published" value="1"
                       class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-2 focus:ring-blue-500"
                       @checked(session()->hasOldInput() ? old('is_published') : $content->is_published)>
                <span>Terbitkan konten ini</span>
            </label>

            <div class="flex flex-wrap justify-end gap-3 border-t border-gray-100 pt-4">
                <a href="{{ route('admin.contents.index') }}"
                   class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                    Simpan
                </button>
            </div>
        </form>
    </section>
</x-admin-layout>