<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - KlikKerja</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <header class="border-b border-gray-200 bg-white">
        <div class="mx-auto flex max-w-3xl items-center justify-between px-4 py-3.5 sm:px-6">
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">KK</span>
                <span class="font-semibold text-gray-900">KlikKerja</span>
            </a>
            <div class="flex items-center gap-3">
                <a href="{{ route('settings.show') }}"
                   class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                    Pengaturan Akun
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-3xl space-y-6 px-4 py-6 sm:px-6 sm:py-8">
        <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
            <a href="{{ route('beranda') }}" class="hover:text-gray-700">Beranda</a>
            <span class="mx-1.5">/</span>
            <span class="font-medium text-gray-900">Profil Pencari Kerja</span>
        </nav>

        {{-- Identitas: nama dan foto berasal dari tabel users --}}
        <section class="rounded-xl bg-white p-6 shadow">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                @if ($user->avatar_url)
                    {{-- no-referrer: foto Google kadang gagal dimuat tanpa ini --}}
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-16 w-16 shrink-0 rounded-full border border-gray-200 object-cover" referrerpolicy="no-referrer">
                @endif
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-xl font-bold text-gray-900">{{ $user->name }}</h1>
                        <x-verification-badge :status="$user->verification_status" />
                    </div>
                    <p class="mt-1 text-sm text-gray-600">Pencari Kerja</p>
                </div>
            </div>
        </section>

        {{-- Ringkasan --}}
        <section class="rounded-xl bg-white p-6 shadow">
            <h2 class="text-lg font-semibold text-gray-900">Ringkasan Diri</h2>
            <p class="mt-1 text-sm text-gray-600">Ceritakan keahlian atau pengalaman singkat Anda agar mudah dipahami pemberi kerja.</p>

            @if (session('status'))
                <div class="mt-4 flex items-start gap-2.5 rounded-lg border border-green-200 bg-green-50 p-3 text-sm text-green-800">
                    <svg class="h-5 w-5 shrink-0 text-green-600 mt-0.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" />
                    </svg>
                    <p>{{ session('status') }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" class="mt-4 space-y-3">
                @csrf
                {{-- Browser hanya mengenal GET dan POST; @method memberi tahu Laravel ini PUT --}}
                @method('PUT')

                <textarea name="summary" rows="4" maxlength="300"
                          class="w-full rounded-lg border border-gray-300 p-3 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"
                          placeholder="Ceritakan singkat tentang diri dan keahlian Anda (maks. 300 karakter)">{{ old('summary', $profile->summary) }}</textarea>

                @error('summary')
                    <p class="text-sm text-red-600">{{ $message }}</p>
                @enderror

                <div class="flex justify-end">
                    <button type="submit"
                            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors">
                        Simpan Ringkasan
                    </button>
                </div>
            </form>
        </section>

        {{-- Pengalaman kerja --}}
        <section class="rounded-xl bg-white p-6 shadow">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">Pengalaman Kerja</h2>
                <p class="mt-0.5 text-sm text-gray-500">
                    {{ $experiences->count() }} dari {{ \App\Models\WorkExperience::MAX_PER_PROFILE }} entri tersimpan
                </p>
            </div>

            {{-- Semua pesan error kecuali milik ringkasan (yang tampil di bagiannya sendiri) --}}
            @php $experienceErrors = collect($errors->getMessages())->except('summary')->flatten(); @endphp
            @if ($experienceErrors->isNotEmpty())
                <ul class="mt-4 list-disc rounded-lg border border-red-200 bg-red-50 p-3.5 pl-8 text-sm text-red-700">
                    @foreach ($experienceErrors as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            <ul class="mt-4 space-y-3">
                @forelse ($experiences as $experience)
                    <li class="rounded-xl border border-gray-200 bg-gray-50/60 p-4">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $experience->title }}</p>
                            @if ($experience->workplace)
                                <p class="text-sm text-gray-600">{{ $experience->workplace }}</p>
                            @endif
                            <p class="mt-0.5 text-xs text-gray-500">
                                {{ $experience->started_at?->translatedFormat('M Y') ?? '?' }}
                                &ndash;
                                {{ $experience->ended_at?->translatedFormat('M Y') ?? 'sekarang' }}
                            </p>
                        </div>

                        @if ($experience->description)
                            <p class="mt-2.5 text-sm text-gray-700 leading-relaxed">{{ $experience->description }}</p>
                        @endif

                        <div class="mt-3 flex flex-wrap items-center gap-4 border-t border-gray-200 pt-3">
                            <details class="flex-1 min-w-[200px]">
                                <summary class="cursor-pointer text-sm font-medium text-blue-600 hover:text-blue-700">Ubah</summary>
                                <form method="POST" action="{{ route('experience.update', $experience) }}" class="mt-3 space-y-3 rounded-lg border border-gray-200 bg-white p-4">
                                    @csrf
                                    @method('PUT')
                                    @include('profil.form-pengalaman', ['experience' => $experience])
                                    <button type="submit"
                                            class="rounded-lg bg-blue-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                                        Simpan perubahan
                                    </button>
                                </form>
                            </details>

                            <form method="POST" action="{{ route('experience.destroy', $experience) }}"
                                  onsubmit="return confirm('Hapus pengalaman ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-700 hover:underline">Hapus</button>
                            </form>
                        </div>
                    </li>
                @empty
                    <li class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4 text-center text-sm text-gray-500">
                        Belum ada pengalaman kerja.
                    </li>
                @endforelse
            </ul>

            {{-- Form tambah disembunyikan kalau sudah mencapai batas --}}
            @if ($experiences->count() < \App\Models\WorkExperience::MAX_PER_PROFILE)
                <details class="mt-5 rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <summary class="cursor-pointer text-sm font-semibold text-blue-600 hover:text-blue-700">+ Tambah pengalaman kerja</summary>
                    <form method="POST" action="{{ route('experience.store') }}" class="mt-4 space-y-3">
                        @csrf
                        @include('profil.form-pengalaman')
                        <button type="submit"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                            Tambah Pengalaman
                        </button>
                    </form>
                </details>
            @endif
        </section>
    </main>
</body>
</html>