<x-admin-layout title="Riwayat Moderasi">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('admin.reports.index') }}" class="hover:text-gray-700">Laporan</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">Riwayat Moderasi</span>
    </nav>

    <div>
        <h1 class="text-2xl font-bold text-gray-900">Riwayat Moderasi</h1>
        <p class="mt-1 text-sm text-gray-600">Tinjau tindakan moderasi yang telah dilakukan pada lowongan.</p>
    </div>

    <section class="overflow-hidden rounded-xl bg-white shadow">
        @forelse ($moderations as $moderation)
            @if ($loop->first)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <th scope="col" class="px-5 py-3">Waktu tindakan</th>
                                <th scope="col" class="px-5 py-3">Tindakan</th>
                                <th scope="col" class="px-5 py-3">Lowongan</th>
                                <th scope="col" class="px-5 py-3">Alasan</th>
                                <th scope="col" class="px-5 py-3">Admin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
            @endif
                            <tr class="align-top hover:bg-gray-50 transition-colors">
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $moderation->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H.i') }} WIB
                                </td>
                                <td class="px-5 py-4 text-sm font-medium text-gray-900">
                                    {{ $moderation->action->label() }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">
                                    {{ $moderation->jobPosting?->title ?? 'Lowongan tidak tersedia' }}
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">{{ $moderation->reason }}</td>
                                <td class="px-5 py-4 text-sm text-gray-700">
                                    {{ $moderation->admin?->name ?? 'Admin tidak tersedia' }}
                                </td>
                            </tr>
            @if ($loop->last)
                        </tbody>
                    </table>
                </div>
            @endif
        @empty
            <div class="px-6 py-14 text-center">
                <h2 class="text-base font-semibold text-gray-900">Belum ada riwayat moderasi</h2>
                <p class="mx-auto mt-1.5 max-w-lg text-sm text-gray-600">
                    Tindakan moderasi pada lowongan akan tercatat dan ditampilkan di sini.
                </p>
            </div>
        @endforelse
    </section>

    @if ($moderations->hasPages())
        <div>{{ $moderations->links() }}</div>
    @endif
</x-admin-layout>
