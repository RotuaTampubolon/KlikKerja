<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Riwayat Moderasi - KlikKerja</title>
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
            <h1 class="text-3xl font-bold text-gray-900">Riwayat Moderasi</h1>
            <p class="mt-2 text-gray-600">Tinjau tindakan moderasi yang telah dilakukan pada lowongan.</p>
        </div>

        <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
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
                                <tr class="align-top">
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
                <div class="px-6 py-16 text-center">
                    <h2 class="text-lg font-semibold text-gray-900">Belum ada riwayat moderasi</h2>
                    <p class="mx-auto mt-2 max-w-lg text-sm text-gray-600">
                        Tindakan moderasi pada lowongan akan tercatat dan ditampilkan di sini.
                    </p>
                </div>
            @endforelse
        </section>

        @if ($moderations->hasPages())
            <div class="mt-6">{{ $moderations->links() }}</div>
        @endif
    </main>
</body>
</html>
