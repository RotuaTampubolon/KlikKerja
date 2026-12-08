
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelamar - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-4xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <a href="{{ route('job-postings.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Kembali ke Lowongan Saya
            </a>
        </div>
    </header>

    <main class="mx-auto max-w-4xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('job-postings.index') }}" class="hover:text-gray-700">Lowongan Saya</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Daftar Pelamar</span>
        </nav>

        <section class="rounded-xl bg-white p-6 shadow">
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">Daftar Pelamar</h1>
            <p class="mt-1 text-base font-medium text-blue-600">{{ $job->title }}</p>
            <p class="mt-1 text-xs sm:text-sm text-gray-500">Total pelamar pada halaman ini: {{ $applicants->count() }}</p>
        </section>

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
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <div class="space-y-4">
            @forelse ($applicants as $application)
                <div class="flex flex-col gap-4 rounded-xl bg-white p-5 shadow sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-gray-900">
                            {{ $application->seekerProfile->user->name ?? 'Nama tidak tersedia' }}
                        </h3>
                        <p class="mt-1 text-xs text-gray-500">
                            Tanggal melamar: {{ $application->created_at->format('d-m-Y H:i') }}
                        </p>
                        <p class="mt-1.5 text-sm text-gray-700">
                            Status:
                            <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-medium capitalize text-gray-800">
                                {{ $application->status->value }}
                            </span>
                        </p>
                    </div>

                    @if (!$application->status->isFinal())
                        <div class="flex flex-wrap gap-2">
                            <form method="POST"
                                  action="{{ route('applicants.update', [$job, $application]) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="accepted">

                                <button type="submit"
                                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                                    Terima
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('applicants.update', [$job, $application]) }}">
                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="rejected">

                                <button type="submit"
                                        class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                                    Tolak
                                </button>
                            </form>
                        </div>
                    @else
                        <span class="text-xs font-medium text-gray-500">Keputusan sudah diberikan.</span>
                    @endif
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center text-sm text-gray-500">
                    Belum ada pelamar untuk lowongan ini.
                </div>
            @endforelse
        </div>

        <div>{{ $applicants->links() }}</div>
    </main>
</body>
</html>
