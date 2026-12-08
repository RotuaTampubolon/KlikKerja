@props(['title' => 'Admin'])
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} - Admin KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-3 px-4 py-3.5 sm:px-6 text-sm">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 font-semibold text-gray-900">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span>Admin KlikKerja</span>
            </a>

            <div class="flex flex-wrap items-center gap-1 sm:ml-4">
                <a href="{{ route('admin.dashboard') }}"
                   class="rounded-lg px-3 py-1.5 font-medium transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-lg px-3 py-1.5 font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Pengguna
                </a>
                <a href="{{ route('admin.verifikasi.index') }}"
                   class="rounded-lg px-3 py-1.5 font-medium transition-colors {{ request()->routeIs('admin.verifikasi.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Verifikasi
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="rounded-lg px-3 py-1.5 font-medium transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Laporan
                </a>
                <a href="{{ route('admin.contents.index') }}"
                   class="rounded-lg px-3 py-1.5 font-medium transition-colors {{ request()->routeIs('admin.contents.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Konten
                </a>
                <a href="{{ route('admin.tickets.index') }}"
                   class="rounded-lg px-3 py-1.5 font-medium transition-colors {{ request()->routeIs('admin.tickets.*') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900' }}">
                    Tiket
                </a>
            </div>

            <form method="POST" action="{{ route('admin.logout') }}" class="ml-auto">
                @csrf
                <button type="submit"
                        class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Keluar
                </button>
            </form>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        @if (session('status'))
            <div class="flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 p-3.5 text-sm text-green-800">
                <svg class="h-5 w-5 shrink-0 text-green-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                </svg>
                <p>{{ session('status') }}</p>
            </div>
        @endif

        @if ($errors->any())
            <ul class="list-disc rounded-lg border border-red-200 bg-red-50 p-3.5 pl-8 text-sm text-red-700">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif

        {{ $slot }}
    </main>
</body>
</html>