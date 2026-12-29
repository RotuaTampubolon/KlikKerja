<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengaturan Akun - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-3xl space-y-5 px-4 py-6 sm:px-6 sm:py-8">
        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        @if ($errors->any())
            <x-ui.alert variant="danger">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </x-ui.alert>
        @endif

        <x-ui.card>
            <x-ui.page-header title="Pengaturan Akun" />

            <div class="mt-5 flex items-center gap-4 border-b border-line pb-5">
                @if ($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="Foto {{ $user->name }}"
                         class="h-14 w-14 shrink-0 rounded-full object-cover" referrerpolicy="no-referrer">
                @endif
                <div class="min-w-0">
                    <p class="break-all text-base text-muted">{{ $user->email }}</p>
                    <p class="mt-1 text-sm leading-5 text-muted">{{ $user->google_id ? 'Email dan foto mengikuti akun Google Anda.' : 'Email ini Anda pakai untuk masuk.' }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('settings.update') }}" class="mt-5 grid gap-4">
                @csrf
                @method('PUT')
                <x-ui.input
                    id="name"
                    name="name"
                    type="text"
                    label="Nama"
                    :value="$user->name"
                    maxlength="100"
                    required
                />
                <x-ui.button type="submit" class="w-full sm:w-fit">Simpan</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card>
            <h2 class="text-xl font-semibold">Nomor WhatsApp</h2>
            @if ($user->verification_status === \App\Enums\VerificationStatus::Verified)
                @php($pakaiOtp = \App\Services\Otp\OtpService::wajib())
                @php($nomorBaru = $pakaiOtp ? session('pengaturan.nomor_baru') : null)
                <p class="mt-2 text-base text-muted">Nomor saat ini: <strong class="text-ink">{{ $user->whatsapp_number ? '+'.$user->whatsapp_number : 'Belum ada' }}</strong></p>

                <form method="POST" action="{{ route('settings.whatsapp.send') }}" class="mt-4 grid gap-3">
                    @csrf
                    <x-ui.input id="nomor" name="nomor" type="tel" label="Nomor WhatsApp baru" :value="$nomorBaru" placeholder="0812xxxxxxxx" required />
                    <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">{{ ! $pakaiOtp ? 'Simpan nomor baru' : ($nomorBaru ? 'Kirim ulang kode' : 'Kirim kode') }}</x-ui.button>
                </form>

                @if ($nomorBaru)
                    <form method="POST" action="{{ route('settings.whatsapp.confirm') }}" class="mt-5 grid gap-3 border-t border-line pt-5">
                        @csrf
                        <x-ui.input id="kode" name="kode" type="text" inputmode="numeric" autocomplete="one-time-code" maxlength="6" label="Kode 6 angka" required />
                        <x-ui.button type="submit" class="w-full sm:w-fit">Simpan nomor baru</x-ui.button>
                    </form>
                @endif
            @else
                <p class="mt-2 text-base text-muted">Nomor WhatsApp diisi lewat verifikasi akun.</p>
                <x-ui.button href="{{ route('verifikasi.show') }}" variant="secondary" class="mt-4">Buka verifikasi</x-ui.button>
            @endif
        </x-ui.card>

        <section class="rounded-card border border-danger/30 bg-surface p-5 shadow-soft">
            <h2 class="text-xl font-semibold text-danger">Hapus akun</h2>

            @if ($user->deletion_requested_at)
                <p class="mt-3 max-w-prose text-base leading-6 text-muted">
                    Penghapusan diajukan pada
                    {{ $user->deletion_requested_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB.
                    Akun masih bisa dipakai sampai Admin menghapusnya.
                </p>
                <form method="POST" action="{{ route('settings.delete.cancel') }}" class="mt-4">
                    @csrf
                    @method('DELETE')
                    <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Batalkan pengajuan</x-ui.button>
                </form>
            @else
                <p class="mt-3 max-w-prose text-base leading-6 text-muted">
                    Mengajukan penghapusan akun tidak langsung menghapus data. Ketik <strong class="text-ink">HAPUS</strong> untuk melanjutkan.
                </p>
                <form method="POST" action="{{ route('settings.delete') }}" class="mt-4 grid gap-3 sm:grid-cols-[minmax(0,14rem)_auto] sm:items-end">
                    @csrf
                    <x-ui.input
                        id="confirmation"
                        name="confirmation"
                        type="text"
                        label="Ketik HAPUS"
                        placeholder="HAPUS"
                        required
                    />
                    <x-ui.button type="submit" variant="danger" class="w-full">Ajukan penghapusan</x-ui.button>
                </form>
            @endif
        </section>

        <a href="{{ route('profile.show') }}" class="inline-flex min-h-11 items-center rounded-control px-3 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">&larr; Kembali ke profil</a>
    </main>

    <x-site-footer />
</body>
</html>
