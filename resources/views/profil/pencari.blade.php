<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="mx-auto grid w-full max-w-5xl grid-cols-1 items-start gap-5 px-4 py-6 sm:px-6 sm:py-8 lg:grid-cols-[19rem_minmax(0,1fr)]">
        <x-profil-ringkas :user="$user" peran="Pencari Kerja" :angka="$angka" tautan="applications.index" teks-tautan="Lihat lamaran saya" />

        <div class="grid min-w-0 grid-cols-1 gap-5">
        <x-ui.card>
            <h2 class="text-xl font-semibold">Tentang Anda</h2>
            @if (session('status'))
                <x-ui.alert class="mt-4" variant="success">{{ session('status') }}</x-ui.alert>
            @endif

            <p class="mt-2 text-base leading-6 text-muted">Ringkasan dan pengalaman kerja dilihat pemberi kerja saat Anda melamar.</p>

            @if ($profile->summary)
                <p data-ringkasan class="mt-4 max-w-prose whitespace-pre-line wrap-anywhere text-base leading-7">{{ $profile->summary }}</p>
            @endif

            {{-- Kalau sudah diisi, formulirnya baru terbuka saat menekan "Ubah" atau saat isiannya ditolak. --}}
            <details class="mt-3" @if (! $profile->summary || $errors->has('summary')) open @endif>
                <summary @class(['flex min-h-11 w-fit cursor-pointer items-center text-base font-medium text-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand', 'hidden' => ! $profile->summary])>Ubah</summary>
                <form method="POST" action="{{ route('profile.update') }}" class="mt-2 grid gap-4">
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
            </details>
        </x-ui.card>

        <x-ui.card>
            <div class="flex flex-wrap items-end justify-between gap-2">
                <h2 class="text-xl font-semibold">Pengalaman kerja</h2>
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
                        @if ($experience->started_at)
                            <p class="mt-1 text-sm text-muted">{{ $experience->started_at->translatedFormat('M Y') }} - {{ $experience->ended_at?->translatedFormat('M Y') ?? 'sekarang' }}</p>
                        @endif
                        @if ($experience->description)
                            <p class="mt-2 max-w-prose text-base leading-6">{{ $experience->description }}</p>
                        @endif

                        <div class="relative mt-3 border-t border-line pt-3">
                            <details data-form="{{ $experience->id }}" @if ($experienceErrors->isNotEmpty() && old('form_pengalaman') === (string) $experience->id) open @endif>
                                <summary class="flex min-h-11 w-fit cursor-pointer items-center rounded-control pr-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Ubah</summary>
                                <form method="POST" action="{{ route('experience.update', $experience) }}" class="mt-3 grid gap-3">
                                    @csrf
                                    @method('PUT')
                                    @include('profil.form-pengalaman', ['experience' => $experience])
                                    <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Simpan perubahan</x-ui.button>
                                </form>
                            </details>

                            <form method="POST" action="{{ route('experience.destroy', $experience) }}" class="absolute right-0 top-3"
                                  onsubmit="return confirm('Hapus pengalaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="min-h-11 rounded-control px-2 text-base font-semibold text-danger hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-danger">Hapus</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="py-4">
                        <x-ui.empty-state title="Belum ada pengalaman kerja." description="Tulis pekerjaan yang pernah Anda lakukan, termasuk kerja harian. Pemberi kerja jadi lebih mudah mengenal Anda." />
                    </li>
                @endforelse
            </ul>

            @if ($experiences->count() < \App\Models\WorkExperience::MAX_PER_PROFILE)
                <details data-form="baru" @if ($experienceErrors->isNotEmpty() && old('form_pengalaman') === 'baru') open @endif class="mt-5 border-t border-line pt-4">
                    <summary class="flex min-h-11 w-full cursor-pointer list-none items-center justify-center gap-2 rounded-control border border-brand/35 bg-surface px-5 text-base font-medium text-brand-strong transition-colors hover:border-brand hover:bg-brand-soft focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand sm:w-fit [&::-webkit-details-marker]:hidden"><x-icon name="plus" />Tambah pengalaman</summary>
                    <form method="POST" action="{{ route('experience.store') }}" class="mt-3 grid gap-3">
                        @csrf
                        @include('profil.form-pengalaman', ['experience' => null])
                        <x-ui.button type="submit" class="w-full sm:w-fit">Tambah</x-ui.button>
                    </form>
                </details>
            @endif
        </x-ui.card>
        </div>
    </main>

    <x-site-footer />
</body>
</html>
