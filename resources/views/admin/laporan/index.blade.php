<x-admin-layout title="Laporan Lowongan">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">Laporan Lowongan</span>
    </nav>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Laporan Lowongan</h1>
            <p class="mt-1 text-sm text-gray-600">Tinjau laporan pengguna dan buka detail untuk mengambil tindakan moderasi.</p>
        </div>
        <a href="{{ route('admin.moderations.index') }}"
           class="rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
            Riwayat Moderasi
        </a>
    </div>

    @if (session('success'))
        <div role="status" class="rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <section class="overflow-hidden rounded-xl bg-white shadow">
        @forelse ($reports as $report)
            @if ($loop->first)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr class="text-left text-xs font-semibold uppercase tracking-wide text-gray-500">
                                <th scope="col" class="px-5 py-3">Tanggal</th>
                                <th scope="col" class="px-5 py-3">Pelapor</th>
                                <th scope="col" class="px-5 py-3">Alasan</th>
                                <th scope="col" class="px-5 py-3">Prioritas</th>
                                <th scope="col" class="px-5 py-3">Status</th>
                                <th scope="col" class="px-5 py-3">Lowongan</th>
                                <th scope="col" class="px-5 py-3 text-right">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
            @endif
                            <tr class="align-top hover:bg-gray-50 transition-colors">
                                <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                    {{ $report->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-900">{{ $report->user->name }}</p>
                                    <p class="mt-0.5 text-xs text-gray-500">ID pengguna #{{ $report->user_id }}</p>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">{{ $report->reason->label() }}</td>
                                <td class="px-5 py-4">
                                    <span @class([
                                        'inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                        'bg-red-100 text-red-800' => $report->priority === \App\Enums\ReportPriority::High,
                                        'bg-gray-100 text-gray-700' => $report->priority !== \App\Enums\ReportPriority::High,
                                    ])>
                                        {{ $report->priority->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-semibold text-blue-700">
                                        {{ $report->status->label() }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-700">
                                    @if ($report->reportable instanceof \App\Models\JobPosting)
                                        {{ $report->reportable->title }}
                                    @else
                                        <span class="text-gray-500">Bukan laporan lowongan</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-right">
                                    <a href="{{ route('admin.reports.show', $report) }}"
                                       class="inline-flex rounded-lg border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                        Lihat detail
                                    </a>
                                </td>
                            </tr>
            @if ($loop->last)
                        </tbody>
                    </table>
                </div>
            @endif
        @empty
            <div class="px-6 py-14 text-center">
                <h2 class="text-base font-semibold text-gray-900">Belum ada laporan</h2>
                <p class="mx-auto mt-1.5 max-w-lg text-sm text-gray-600">
                    Laporan lowongan dari pengguna akan muncul di sini untuk ditinjau oleh admin.
                </p>
            </div>
        @endforelse
    </section>

    @if ($reports->hasPages())
        <div>{{ $reports->links() }}</div>
    @endif
</x-admin-layout>
