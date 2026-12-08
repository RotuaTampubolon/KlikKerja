<x-admin-layout title="Tiket Bantuan">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">Tiket Bantuan</span>
    </nav>

    <section class="rounded-xl bg-white p-6 shadow">
        <h1 class="text-xl font-bold text-gray-900">Tiket bantuan</h1>
        <p class="mt-1 text-sm text-gray-600">Kelola dan tugaskan tiket bantuan dari pengguna.</p>

        <form method="GET" action="{{ route('admin.tickets.index') }}" class="mt-5 flex flex-wrap gap-2">
            <select name="status"
                    class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <option value="">Semua status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected(request('status') === $status->value)>{{ $status->label() }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                Filter
            </button>
        </form>

        <div class="mt-5 overflow-x-auto rounded-lg border border-gray-200">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Pengirim</th>
                        <th class="px-4 py-3 font-medium">Subjek</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Ditugaskan</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($tickets as $ticket)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $ticket->user?->name }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $ticket->subject }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium text-gray-800">
                                    {{ $ticket->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $ticket->assignedAdmin?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.tickets.show', $ticket) }}"
                                   class="inline-flex rounded-lg border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Lihat
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada tiket.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $tickets->links() }}</div>
    </section>
</x-admin-layout>