<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Lowongan - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <header class="border-b border-line bg-surface">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-2 px-4 py-2 sm:px-6" aria-label="Navigasi laporan">
            <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-control px-2 text-lg font-semibold text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">KlikKerja Admin</a>
            <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-muted underline underline-offset-2 hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Dashboard</a>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header
            title="Laporan Lowongan"
            description="Tinjau laporan pengguna dan buka detail untuk mengambil tindakan moderasi."
        />

        @if (session('success'))
            <x-ui.alert variant="success">{{ session('success') }}</x-ui.alert>
        @endif

        <ul class="divide-y divide-line border-y border-line">
            @forelse ($reports as $report)
                @php
                    $priorityVariant = $report->priority === \App\Enums\ReportPriority::High ? 'danger' : 'neutral';
                @endphp
                <li class="grid gap-3 py-4 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-start">
                    <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-3">
                        <div>
                            <p class="text-sm text-muted">Tanggal</p>
                            <p class="text-base">{{ $report->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted">Pelapor</p>
                            <p class="text-base font-medium">{{ $report->user->name }}</p>
                            <p class="text-sm text-muted">ID pengguna #{{ $report->user_id }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted">Alasan</p>
                            <p class="text-base">{{ $report->reason->label() }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-muted">Prioritas</p>
                            <div class="mt-1"><x-ui.badge :variant="$priorityVariant">{{ $report->priority->label() }}</x-ui.badge></div>
                        </div>
                        <div>
                            <p class="text-sm text-muted">Status</p>
                            <div class="mt-1"><x-ui.badge variant="info">{{ $report->status->label() }}</x-ui.badge></div>
                        </div>
                        <div>
                            <p class="text-sm text-muted">Lowongan</p>
                            @if ($report->reportable instanceof \App\Models\JobPosting)
                                <p class="text-base">{{ $report->reportable->title }}</p>
                            @else
                                <p class="text-base text-muted">Bukan laporan lowongan</p>
                            @endif
                        </div>
                    </div>
                    <a href="{{ route('admin.reports.show', $report) }}" class="inline-flex min-h-11 items-center rounded-control px-2 font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat detail</a>
                </li>
            @empty
                <li class="py-5">
                    <x-ui.empty-state
                        title="Belum ada laporan"
                        description="Laporan lowongan dari pengguna akan muncul di sini untuk ditinjau oleh admin."
                    />
                </li>
            @endforelse
        </ul>

        <x-ui.pagination class="mt-5" :paginator="$reports" />
    </main>
</body>
</html>
