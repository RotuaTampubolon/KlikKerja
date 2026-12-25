<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto w-full max-w-3xl space-y-5 px-4 py-6 sm:px-6 sm:py-8">
        <x-ui.card>
            <div class="flex items-center gap-4">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-16 w-16 shrink-0 rounded-full object-cover" referrerpolicy="no-referrer">
                @endif
                <div class="min-w-0">
                    <h1 class="text-2xl font-semibold tracking-tight">{{ $user->name }}</h1>
                    <p class="mt-1 text-base text-muted">Pencari Kerja</p>
                    <div class="mt-2">
                        <x-verification-badge :status="$user->verification_status" />
                    </div>
                </div>
            </div>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-xl font-semibold">Ringkasan</h2>
            @if (session('status'))
                <x-ui.alert class="mt-4" variant="success">{{ session('status') }}</x-ui.alert>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="mt-5 grid gap-4">
                @csrf
                @method('PUT')

                <x-ui.textarea
                    id="summary"
                    name="summary"
                    label="Ringkasan"
                    :value="$profile->summary"
                    rows="5"
                    maxlength="300"
                    placeholder="Ceritakan singkat tentang diri dan keahlian Anda (maks. 300 karakter)"
                />

                <x-ui.button type="submit" class="w-full sm:w-fit">Simpan</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card>
            <div class="flex flex-wrap items-end justify-between gap-2">
                <h2 class="text-xl font-semibold">Pengalaman Kerja</h2>
                <p class="text-sm text-muted">
                    {{ $experiences->count() }} dari {{ \App\Models\WorkExperience::MAX_PER_PROFILE }} entri
                </p>
            </div>

            @php $experienceErrors = collect($errors->getMessages())->except('summary')->flatten(); @endphp
            @if ($experienceErrors->isNotEmpty())
                <x-ui.alert class="mt-4" variant="danger">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach ($experienceErrors as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                </x-ui.alert>
            @endif

            <ul class="mt-4 divide-y divide-line">
                @forelse ($experiences as $experience)
                    <li class="py-4 first:pt-0 last:pb-0">
                        <p class="text-lg font-semibold">{{ $experience->title }}</p>
                        @if ($experience->workplace)
                            <p class="mt-1 text-base text-muted">{{ $experience->workplace }}</p>
                        @endif
                        <p class="mt-1 text-sm text-muted">
                            {{ $experience->started_at?->translatedFormat('M Y') ?? '?' }}
                            -
                            {{ $experience->ended_at?->translatedFormat('M Y') ?? 'sekarang' }}
                        </p>
                        @if ($experience->description)
                            <p class="mt-2 max-w-prose text-base leading-6">{{ $experience->description }}</p>
                        @endif

                        <details class="mt-3 border-t border-line pt-3">
                            <summary class="flex min-h-11 cursor-pointer items-center text-base font-medium text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Ubah</summary>
                            <form method="POST" action="{{ route('experience.update', $experience) }}" class="mt-3 grid gap-3">
                                @csrf
                                @method('PUT')
                                @include('profil.form-pengalaman', ['experience' => $experience])
                                <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Simpan perubahan</x-ui.button>
                            </form>
                        </details>

                        <form method="POST" action="{{ route('experience.destroy', $experience) }}" class="mt-2"
                              onsubmit="return confirm('Hapus pengalaman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="min-h-11 rounded-control px-2 text-sm font-medium text-danger underline underline-offset-2 hover:bg-danger-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger">Hapus</button>
                        </form>
                    </li>
                @empty
                    <li class="py-4">
                        <x-ui.empty-state title="Belum ada pengalaman kerja." />
                    </li>
                @endforelse
            </ul>

            @if ($experiences->count() < \App\Models\WorkExperience::MAX_PER_PROFILE)
                <details class="mt-5 border-t border-line pt-4">
                    <summary class="flex min-h-11 cursor-pointer items-center text-base font-semibold text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Tambah pengalaman</summary>
                    <form method="POST" action="{{ route('experience.store') }}" class="mt-3 grid gap-3">
                        @csrf
                        @include('profil.form-pengalaman')
                        <x-ui.button type="submit" class="w-full sm:w-fit">Tambah</x-ui.button>
                    </form>
                </details>
            @endif
        </x-ui.card>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="min-h-11 rounded-control px-3 text-sm font-medium text-muted underline underline-offset-2 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Keluar</button>
        </form>
    </main>
</body>
</html>
