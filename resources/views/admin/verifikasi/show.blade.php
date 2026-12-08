<x-admin-layout title="Periksa Verifikasi">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('admin.verifikasi.index') }}" class="hover:text-gray-700">Antrean Verifikasi</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">{{ $verification->user->name }}</span>
    </nav>

    <section class="rounded-xl bg-white p-6 shadow sm:p-8">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-100 pb-4">
            <h1 class="text-xl font-bold text-gray-900">Periksa Verifikasi</h1>
            <a href="{{ route('admin.verifikasi.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Kembali ke antrean
            </a>
        </div>

        {{-- Penolakan dari service (mis. sudah diputuskan Admin lain, nomor dipakai akun lain), kunci error 'keputusan' --}}
        @error('keputusan')
            <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $message }}</div>
        @enderror

        {{-- Data pengajuan. dl/dt/dd = daftar "label: nilai" yang bermakna bagi pembaca layar. --}}
        <dl class="mt-5 grid gap-x-8 gap-y-4 rounded-lg border border-gray-100 bg-gray-50 p-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-xs text-gray-500">Nama</dt>
                <dd class="mt-0.5 font-medium text-gray-900">{{ $verification->user->name }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Email akun</dt>
                <dd class="mt-0.5 font-medium text-gray-900">{{ $verification->user->email }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Peran</dt>
                <dd class="mt-0.5 font-medium text-gray-900">{{ $verification->user->role?->value === 'employer' ? 'Pemberi Kerja' : 'Pencari Kerja' }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Nomor WhatsApp (sudah lolos OTP)</dt>
                <dd class="mt-0.5 font-medium text-gray-900">{{ $verification->phone_number }}</dd>
            </div>
            <div>
                <dt class="text-xs text-gray-500">Dikirim pada</dt>
                <dd class="mt-0.5 font-medium text-gray-900">{{ $verification->submitted_at->format('d/m/Y H:i') }}</dd>
            </div>
        </dl>

        {{-- KTP dan selfie BERDAMPINGAN (panduan). Gambar dimuat lewat endpoint Tahap 3 yang khusus Admin,
             bukan dari URL publik. Setiap pemuatan gambar tercatat di audit log. --}}
        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <figure class="rounded-lg border border-gray-200 bg-gray-50 p-3">
                <figcaption class="mb-2 text-sm font-semibold text-gray-700">Foto KTP</figcaption>
                <a href="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'ktp']) }}" target="_blank" rel="noopener">
                    <img src="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'ktp']) }}"
                         alt="Foto KTP {{ $verification->user->name }}" class="w-full rounded-lg border border-gray-200 bg-white object-contain">
                </a>
            </figure>
            <figure class="rounded-lg border border-gray-200 bg-gray-50 p-3">
                <figcaption class="mb-2 text-sm font-semibold text-gray-700">Selfie memegang KTP</figcaption>
                <a href="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'selfie']) }}" target="_blank" rel="noopener">
                    <img src="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'selfie']) }}"
                         alt="Selfie memegang KTP {{ $verification->user->name }}" class="w-full rounded-lg border border-gray-200 bg-white object-contain">
                </a>
            </figure>
        </div>
        <p class="mt-2 text-xs text-gray-500">Klik gambar untuk membuka ukuran penuh di tab baru.</p>

        @if ($menunggu)
            {{-- BELUM diputuskan: tampilkan dua form keputusan --}}
            <div class="mt-8 grid gap-6 border-t border-gray-200 pt-6 md:grid-cols-2">
                <form method="POST" action="{{ route('admin.verifikasi.setujui', $verification) }}"
                      onsubmit="return confirm('Setujui verifikasi ini? Keputusan tidak dapat diubah.')"
                      class="flex flex-col justify-between rounded-xl border border-emerald-200 bg-emerald-50/40 p-5">
                    {{-- Token anti-CSRF: wajib di setiap form POST --}}
                    @csrf
                    <p class="mb-4 text-sm text-gray-700">Pastikan KTP terbaca jelas dan wajah pada selfie sesuai dengan foto KTP.</p>
                    <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-emerald-700 transition-colors">
                        Setujui verifikasi
                    </button>
                </form>

                <form method="POST" action="{{ route('admin.verifikasi.tolak', $verification) }}"
                      class="rounded-xl border border-red-200 bg-red-50/30 p-5">
                    @csrf
                    <label for="alasan" class="block text-sm font-medium text-gray-800">Alasan penolakan (dibaca pengguna)</label>
                    {{-- old('alasan') mengisi ulang isian jika validasi gagal, agar Admin tidak mengetik dari awal --}}
                    <textarea id="alasan" name="alasan" rows="3" required minlength="10" maxlength="500"
                              placeholder="Contoh: Foto KTP buram, nomor NIK tidak terbaca."
                              class="mt-1.5 w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500">{{ old('alasan') }}</textarea>
                    @error('alasan')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="mt-3 w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                        Tolak verifikasi
                    </button>
                </form>
            </div>
        @else
            {{-- SUDAH diputuskan: tampilkan hasilnya, tanpa tombol (status akhir tidak dapat diubah) --}}
            <div class="mt-8 border-t border-gray-200 pt-6 text-sm">
                @if ($verification->status->value === 'verified')
                    <p class="font-semibold text-emerald-700">Pengajuan ini sudah disetujui.</p>
                @else
                    <p class="font-semibold text-red-700">Pengajuan ini sudah ditolak.</p>
                    <p class="mt-1 text-gray-700">Alasan: {{ $verification->rejected_reason }}</p>
                @endif
                <p class="mt-1 text-gray-500">
                    Oleh {{ $verification->reviewer?->name ?? 'Admin yang sudah dihapus' }}
                    pada {{ $verification->reviewed_at?->format('d/m/Y H:i') }}
                </p>
            </div>
        @endif
    </section>
</x-admin-layout>