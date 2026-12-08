<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('help.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Pusat Bantuan
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('help.index') }}" class="hover:text-gray-700">Pusat Bantuan</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Detail Tiket</span>
        </nav>

        <article class="rounded-xl bg-white p-6 shadow sm:p-8">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-gray-100 pb-4">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">{{ $ticket->subject }}</h1>
                    <p class="mt-1 text-xs text-gray-500">Dikirim {{ $ticket->created_at->diffForHumans() }}</p>
                </div>
                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-800">
                    {{ $ticket->status->label() }}
                </span>
            </div>

            <div class="mt-5 text-sm text-gray-700 leading-relaxed">
                {!! nl2br(e($ticket->message)) !!}
            </div>
        </article>
    </main>
</body>
</html>