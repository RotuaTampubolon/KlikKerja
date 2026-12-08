<x-admin-layout :title="$ticket->subject">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('admin.tickets.index') }}" class="hover:text-gray-700">Tiket Bantuan</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">{{ $ticket->subject }}</span>
    </nav>

    <section class="rounded-xl bg-white p-6 shadow sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ $ticket->subject }}</h1>
                <p class="mt-1 text-xs sm:text-sm text-gray-500">
                    Pengirim: <span class="font-medium text-gray-800">{{ $ticket->user?->name }}</span>
                    &bull; Dikirim {{ $ticket->created_at->diffForHumans() }}
                </p>
            </div>
            <a href="{{ route('admin.tickets.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Kembali
            </a>
        </div>

        <div class="mt-5 rounded-lg border border-gray-100 bg-gray-50 p-4 text-sm text-gray-700 leading-relaxed">
            {!! nl2br(e($ticket->message)) !!}
        </div>

        <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="mt-6 space-y-4 border-t border-gray-100 pt-6">
            @csrf
            @method('PATCH')

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-800">Status</label>
                    <select id="status" name="status"
                            class="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->value }}"
                                @selected(old('status', $ticket->status->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="assigned_to" class="block text-sm font-medium text-gray-800">Ditugaskan ke</label>
                    <select id="assigned_to" name="assigned_to"
                            class="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                        <option value="">Belum ditugaskan</option>
                        @foreach ($admins as $admin)
                            <option value="{{ $admin->id }}"
                                @selected((string) old('assigned_to', $ticket->assigned_to) === (string) $admin->id)>{{ $admin->name }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.tickets.index') }}"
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