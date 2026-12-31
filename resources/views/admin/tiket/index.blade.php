<x-admin-layout title="Tiket Bantuan">
    <section>
        <x-ui.page-header title="Tiket bantuan" />

        <form method="GET" action="{{ route('admin.tickets.index') }}" class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end">
            <x-ui.select id="status" name="status" label="Status">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </x-ui.select>
            <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Filter</x-ui.button>
        </form>

        <ul class="mt-5 divide-y divide-line rounded-card bg-surface px-5 shadow-soft">
            @forelse ($tickets as $ticket)
                <li class="grid gap-3 py-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-center">
                    <div class="grid gap-2 sm:grid-cols-[minmax(10rem,0.7fr)_minmax(0,1.3fr)_minmax(8rem,0.7fr)_minmax(8rem,0.7fr)] sm:items-center sm:gap-4">
                        <p class="text-base">{{ $ticket->user?->name }}<span class="block text-sm text-muted">{{ $ticket->created_at->translatedFormat('j M Y') }}</span></p>
                        <h2 class="text-base font-semibold">{{ $ticket->subject }}</h2>
                        <x-ui.badge class="w-fit">{{ $ticket->status->label() }}</x-ui.badge>
                        <p class="text-sm text-muted">Ditugaskan: {{ $ticket->assignedAdmin?->name ?? '-' }}</p>
                    </div>
                    <a href="{{ route('admin.tickets.show', $ticket) }}" class="inline-flex min-h-11 items-center rounded-control px-2 font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat</a>
                </li>
            @empty
                <li class="py-5">
                    <x-ui.empty-state title="Belum ada tiket." />
                </li>
            @endforelse
        </ul>

        <x-ui.pagination class="mt-5" :paginator="$tickets" />
    </section>
</x-admin-layout>
