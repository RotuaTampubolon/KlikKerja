@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Admin KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <header class="border-b border-line bg-surface">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-2 gap-y-1 px-4 py-2 text-sm sm:px-6" aria-label="Navigasi admin">
            <div class="flex w-full flex-wrap items-center justify-between border-b border-line pb-2 sm:border-0 sm:pb-0">
                <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-control px-2 font-semibold text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Admin KlikKerja</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="min-h-11 rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Keluar</button>
                </form>
            </div>
            <div class="flex w-full flex-wrap gap-1 py-1">
                <a href="{{ route('admin.users.index') }}" class="flex min-h-11 items-center rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Pengguna</a>
                <a href="{{ route('admin.verifikasi.index') }}" class="flex min-h-11 items-center rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Verifikasi</a>
                <a href="{{ route('admin.job-postings.index') }}" class="flex min-h-11 items-center rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lowongan</a>
                <a href="{{ route('admin.reports.index') }}" class="flex min-h-11 items-center rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Laporan</a>
                <a href="{{ route('admin.moderations.index') }}" class="flex min-h-11 items-center rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Moderasi</a>
                <a href="{{ route('admin.contents.index') }}" class="flex min-h-11 items-center rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Konten</a>
                <a href="{{ route('admin.tickets.index') }}" class="flex min-h-11 items-center rounded-control px-3 font-medium text-muted transition-colors hover:bg-paper hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Tiket</a>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        @if (isset($errors) && $errors->any())
            <x-ui.alert variant="danger">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        {{ $slot }}
    </main>
</body>
</html>