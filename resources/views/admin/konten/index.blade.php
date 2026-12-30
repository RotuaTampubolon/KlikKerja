<x-admin-layout title="Konten">
    <section>
        <x-ui.page-header title="Konten">
            <x-ui.button href="{{ route('admin.contents.create') }}">Tambah konten</x-ui.button>
        </x-ui.page-header>

        @if (session('status'))
            <x-ui.alert class="mt-5" variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <form method="GET" action="{{ route('admin.contents.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end">
            <x-ui.select id="type" name="type" label="Jenis konten">
                <option value="">Semua jenis</option>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(request('type') === $type->value)>{{ $type->label() }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Filter</x-ui.button>
        </form>

        <ul class="mt-5 divide-y divide-line rounded-card bg-surface px-5 shadow-soft">
            @forelse ($contents as $content)
                <li class="flex flex-col gap-3 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="grid min-w-0 gap-1 sm:grid-cols-[minmax(8rem,0.5fr)_minmax(0,1.5fr)_5rem_5rem] sm:items-center sm:gap-4">
                        <p class="text-sm text-muted">{{ $content->type->label() }}</p>
                        <h2 class="break-words text-base font-semibold">{{ $content->title }}</h2>
                        <p class="text-sm text-muted">Urutan {{ $content->sort_order }}</p>
                        <x-ui.badge :variant="$content->is_published ? 'success' : 'neutral'">{{ $content->is_published ? 'Terbit' : 'Draf' }}</x-ui.badge>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <x-ui.button href="{{ route('admin.contents.edit', $content) }}" variant="secondary">Ubah</x-ui.button>
                        <form method="POST" action="{{ route('admin.contents.destroy', $content) }}"
                              onsubmit="return confirm('Hapus konten ini?')">
                            @csrf
                            @method('DELETE')
                            <x-ui.button type="submit" variant="danger">Hapus</x-ui.button>
                        </form>
                    </div>
                </li>
            @empty
                <li class="py-5">
                    <x-ui.empty-state title="Belum ada konten." />
                </li>
            @endforelse
        </ul>

        <x-ui.pagination class="mt-5" :paginator="$contents" />
    </section>
</x-admin-layout>
