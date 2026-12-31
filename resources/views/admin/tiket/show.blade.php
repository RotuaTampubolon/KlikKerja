<x-admin-layout :title="$ticket->subject">
    <article class="rounded-card border border-line bg-surface p-5 shadow-soft">
        <x-ui.page-header :title="$ticket->subject">
            <x-ui.badge>{{ $ticket->status->label() }}</x-ui.badge>
        </x-ui.page-header>

        <p class="mt-4 text-sm text-muted">Pengirim: {{ $ticket->user?->name }}{{ $ticket->user ? ' ('.$ticket->user->email.')' : '' }}</p>
        <p class="mt-1 text-sm text-muted">Dikirim: {{ $ticket->created_at->diffForHumans() }}</p>
        <div class="mt-5 border-t border-line pt-5 text-base leading-7">
            {!! nl2br(e($ticket->message)) !!}
        </div>
    </article>

    <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}" class="mt-5 grid gap-5 rounded-card border border-line bg-surface p-5 shadow-soft sm:grid-cols-2">
        @csrf
        @method('PATCH')

        <div class="sm:col-span-2">
            <x-ui.textarea name="admin_reply" label="Balasan" :value="$ticket->admin_reply" rows="5" maxlength="2000" hint="Dibaca pengirim di halaman tiketnya. Wajib diisi sebelum tiket ditandai Selesai." />
        </div>

        <x-ui.select id="status" name="status" label="Status" required>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $ticket->status->value) === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </x-ui.select>

        <x-ui.select id="assigned_to" name="assigned_to" label="Ditugaskan ke">
            <option value="">Belum ditugaskan</option>
            @foreach ($admins as $admin)
                <option value="{{ $admin->id }}" @selected((string) old('assigned_to', $ticket->assigned_to) === (string) $admin->id)>{{ $admin->name }}</option>
            @endforeach
        </x-ui.select>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <x-ui.button href="{{ route('admin.tickets.index') }}" variant="secondary" class="w-full sm:w-fit">Kembali</x-ui.button>
            <x-ui.button type="submit" class="w-full sm:w-fit">Simpan</x-ui.button>
        </div>
    </form>
</x-admin-layout>
