<x-admin-layout title="Periksa Verifikasi">
    <section class="rounded-card border border-line bg-surface p-5 shadow-soft sm:p-6">
        <x-ui.page-header title="Periksa Verifikasi">
            <a href="{{ route('admin.verifikasi.index') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke antrean</a>
        </x-ui.page-header>

        @error('keputusan')
            <x-ui.alert class="mt-5" variant="danger">{{ $message }}</x-ui.alert>
        @enderror

        <dl class="mt-5 grid gap-4 border-b border-line pb-5 sm:grid-cols-2">
            <div>
                <dt class="text-sm text-muted">Nama</dt>
                <dd class="mt-1 text-base font-medium">{{ $verification->user->name }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Email akun</dt>
                <dd class="mt-1 break-all text-base font-medium">{{ $verification->user->email }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Peran</dt>
                <dd class="mt-1 text-base font-medium">{{ $verification->user->role?->value === 'employer' ? 'Pemberi Kerja' : 'Pencari Kerja' }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Nomor WhatsApp (sudah lolos OTP)</dt>
                <dd class="mt-1 text-base font-medium">{{ $verification->phone_number }}</dd>
            </div>
            <div>
                <dt class="text-sm text-muted">Dikirim pada</dt>
                <dd class="mt-1 text-base font-medium">{{ $verification->submitted_at->format('d/m/Y H:i') }}</dd>
            </div>
        </dl>

        <div class="mt-6 grid gap-5 md:grid-cols-2">
            <figure class="grid content-start gap-2">
                <figcaption class="text-base font-semibold">Foto KTP</figcaption>
                <a href="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'ktp']) }}" target="_blank" rel="noopener" class="rounded-control focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                    <img src="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'ktp']) }}"
                         alt="Foto KTP {{ $verification->user->name }}" class="max-h-96 w-full rounded-control border border-line bg-paper object-contain">
                </a>
            </figure>
            <figure class="grid content-start gap-2">
                <figcaption class="text-base font-semibold">Selfie memegang KTP</figcaption>
                <a href="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'selfie']) }}" target="_blank" rel="noopener" class="rounded-control focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                    <img src="{{ route('verifikasi.dokumen.show', ['verification' => $verification->id, 'type' => 'selfie']) }}"
                         alt="Selfie memegang KTP {{ $verification->user->name }}" class="max-h-96 w-full rounded-control border border-line bg-paper object-contain">
                </a>
            </figure>
        </div>
        <p class="mt-3 text-sm text-muted">Klik gambar untuk membuka ukuran penuh di tab baru.</p>

        @if ($menunggu)
            <div class="mt-7 grid gap-5 border-t border-line pt-6 md:grid-cols-2">
                <form method="POST" action="{{ route('admin.verifikasi.setujui', $verification) }}"
                      onsubmit="return confirm('Setujui verifikasi ini? Keputusan tidak dapat diubah.')" class="grid content-start gap-4">
                    @csrf
                    <p class="text-base leading-6 text-muted">Pastikan KTP terbaca jelas dan wajah pada selfie sesuai dengan foto KTP.</p>
                    <x-ui.button type="submit" class="w-full">Setujui verifikasi</x-ui.button>
                </form>

                <form method="POST" action="{{ route('admin.verifikasi.tolak', $verification) }}" class="grid content-start gap-4">
                    @csrf
                    <x-ui.textarea
                        id="alasan"
                        name="alasan"
                        label="Alasan penolakan (dibaca pengguna)"
                        :value="old('alasan')"
                        rows="3"
                        minlength="10"
                        maxlength="500"
                        placeholder="Contoh: Foto KTP buram, nomor NIK tidak terbaca."
                        required
                    />
                    <x-ui.button type="submit" variant="danger" class="w-full">Tolak verifikasi</x-ui.button>
                </form>
            </div>
        @else
            <div class="mt-7 border-t border-line pt-5">
                @if ($verification->status->value === 'verified')
                    <x-ui.alert variant="success">Pengajuan ini sudah disetujui.</x-ui.alert>
                @else
                    <x-ui.alert variant="danger" title="Pengajuan ini sudah ditolak.">
                        <p>Alasan: {{ $verification->rejected_reason }}</p>
                    </x-ui.alert>
                @endif
                <p class="mt-3 text-sm text-muted">
                    Oleh {{ $verification->reviewer?->name ?? 'Admin yang sudah dihapus' }}
                    pada {{ $verification->reviewed_at?->format('d/m/Y H:i') }}
                </p>
            </div>
        @endif
    </section>
</x-admin-layout>
