<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-green-700">KlikKerja Admin</a>
            <a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-gray-600 hover:text-green-700">Dashboard</a>
        </div>
    </header>

    <main class="mx-auto max-w-7xl px-6 py-10">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Laporan Lowongan</h1>
            <p class="mt-2 text-gray-600">Tinjau laporan pengguna dan buka detail untuk mengambil tindakan moderasi.</p>
        </div>

        @if (session('success'))
            <div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 p-4 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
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
                                    <th scope="col" class="px-5 py-3"><span class="sr-only">Tindakan</span></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                @endif
                                <tr class="align-top">
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $report->created_at->format('d/m/Y H:i') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-gray-900">{{ $report->user->name }}</p>
                                        <p class="mt-1 text-xs text-gray-500">ID pengguna #{{ $report->user_id }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-700">{{ $report->reason->label() }}</td>
                                    <td class="px-5 py-4">
                                        <span @class([
                                            'inline-flex rounded-full px-2.5 py-1 text-xs font-semibold',
                                            'bg-red-100 text-red-800' => $report->priority === \App\Enums\ReportPriority::High,
                                            'bg-gray-100 text-gray-700' => $report->priority !== \App\Enums\ReportPriority::High,
                                        ])>
                                            {{ $report->priority->label() }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-800">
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
                                           class="font-semibold text-green-700 hover:text-green-900">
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
                <div class="px-6 py-16 text-center">
                    <h2 class="text-lg font-semibold text-gray-900">Belum ada laporan</h2>
                    <p class="mx-auto mt-2 max-w-lg text-sm text-gray-600">
                        Laporan lowongan dari pengguna akan muncul di sini untuk ditinjau oleh admin.
                    </p>
                </div>
            @endforelse
        </section>

        @if ($reports->hasPages())
            <div class="mt-6">{{ $reports->links() }}</div>
        @endif
    </main>
</body>
</html>
