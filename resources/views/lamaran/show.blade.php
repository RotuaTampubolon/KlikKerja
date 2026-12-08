<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Lamaran - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('applications.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Daftar Lamaran
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('applications.index') }}" class="hover:text-gray-700">Lamaran Saya</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Detail Lamaran</span>
        </nav>

        <section class="rounded-xl bg-white p-6 shadow sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h1 class="text-xl sm:text-2xl font-bold text-gray-900">{{ $application->job?->title ?? 'Lowongan tidak tersedia' }}</h1>
                    <p class="mt-1 text-xs sm:text-sm text-gray-500">
                        Dikirim {{ $application->created_at->diffForHumans() }}
                    </p>
                </div>
                <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-800">
                    {{ $application->status->label() }}
                </span>
            </div>

            <div class="mt-6 border-t border-gray-100 pt-5">
                @if ($application->status === \App\Enums\ApplicationStatus::Accepted)
                    <div class="flex flex-col gap-3 rounded-lg border border-blue-100 bg-blue-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="text-sm text-gray-700">
                            <p class="font-semibold text-gray-900">Lamaran Anda diterima</p>
                            <p class="mt-0.5 text-xs sm:text-sm">Anda kini dapat membuka kontak WhatsApp Pemberi Kerja.</p>
                        </div>
                        <a href="{{ route('applications.contact.seeker', $application) }}"
                           class="inline-flex shrink-0 items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                            Lihat kontak Pemberi Kerja
                        </a>
                    </div>
                @else
                    <div class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                        <svg class="h-5 w-5 shrink-0 text-amber-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                            <path fill-rule="evenodd" d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z" clip-rule="evenodd" />
                        </svg>
                        <div>
                            <p class="font-semibold">Kontak masih tertutup</p>
                            <p class="mt-0.5">Kontak Pemberi Kerja baru bisa dibuka setelah lamaran Anda diterima.</p>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </main>
</body>
</html>