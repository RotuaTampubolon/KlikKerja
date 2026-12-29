@php
    // Judul mengikuti tahap yang sedang dijalani pengguna.
    $judul = match (true) {
        $sedangDiperiksa => 'Dokumen sedang diperiksa',
        (bool) $nomorTerverifikasi => 'Unggah dokumen identitas',
        default => $pakaiOtp ? 'Verifikasi nomor WhatsApp' : 'Lengkapi nomor WhatsApp',
    };
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $judul }} - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-2xl px-4 py-6 sm:px-6 sm:py-10">
        <x-ui.card>
            <p class="mb-2 text-sm font-semibold text-brand">Verifikasi akun</p>
            <h1 class="text-2xl font-semibold tracking-tight">{{ $judul }}</h1>

            @if (session('status'))
                <x-ui.alert class="mt-5" variant="success">{{ session('status') }}</x-ui.alert>
            @endif

            @error('otp')
                <x-ui.alert class="mt-5" variant="danger">{{ $message }}</x-ui.alert>
            @enderror

            @error('dokumen')
                <x-ui.alert class="mt-5" variant="danger">{{ $message }}</x-ui.alert>
            @enderror

            @if ($sedangDiperiksa)
                <p class="mt-6 max-w-prose text-base leading-6 text-muted">
                    Dokumen Anda sedang diperiksa oleh Admin. Kami akan memberi tahu Anda setelah pemeriksaan selesai.
                </p>

            @elseif ($nomorTerverifikasi)
                @if ($pakaiOtp)
                    <p class="mt-6 text-base leading-6 text-muted">
                        Nomor <strong class="text-ink">{{ $nomorTerverifikasi }}</strong> sudah terverifikasi.
                    </p>
                @else
                    <p class="mt-4 flex flex-wrap items-center gap-x-3 text-base leading-6 text-muted">
                        <span>Nomor WhatsApp: <strong class="text-ink">{{ $nomorTerverifikasi }}</strong></span>
                        <a href="{{ route('verifikasi.show', ['ganti' => 1]) }}" class="inline-flex min-h-11 items-center rounded-control font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Ganti nomor</a>
                    </p>
                @endif

                @if ($alasanPenolakan)
                    <x-ui.alert class="mt-5" variant="warning" title="Verifikasi sebelumnya ditolak">
                        <p>{{ $alasanPenolakan }}</p>
                        <p class="mt-1">Silakan unggah ulang dokumen Anda.</p>
                    </x-ui.alert>
                @endif

                <p class="mt-3 max-w-prose text-base leading-6 text-muted">
                    Foto KTP dan selfie hanya dipakai untuk memeriksa identitas Anda. Dokumen disimpan tertutup
                    dan hanya dapat dilihat Admin yang berwenang.
                </p>

                <form method="POST" action="{{ route('verifikasi.dokumen.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-5">
                    @csrf

                    <div class="grid gap-2">
                        <label for="ktp" class="text-base font-medium">Foto KTP</label>
                        <input id="ktp" type="file" name="ktp" accept="image/jpeg,image/png" required
                            class="min-h-11 w-full rounded-control border border-line bg-surface text-base text-ink file:mr-3 file:min-h-11 file:border-0 file:bg-paper file:px-4 file:font-medium file:text-ink hover:file:bg-line focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                        @error('ktp')
                            <p class="text-sm font-medium text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-2">
                        <label for="selfie" class="text-base font-medium">Selfie memegang KTP</label>
                        <input id="selfie" type="file" name="selfie" accept="image/jpeg,image/png" required
                            class="min-h-11 w-full rounded-control border border-line bg-surface text-base text-ink file:mr-3 file:min-h-11 file:border-0 file:bg-paper file:px-4 file:font-medium file:text-ink hover:file:bg-line focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                        @error('selfie')
                            <p class="text-sm font-medium text-danger">{{ $message }}</p>
                        @enderror
                    </div>

                    <p class="text-sm leading-6 text-muted">
                        Format JPG, JPEG, atau PNG. Maksimal 4 MB per file. Pastikan tulisan pada KTP terbaca jelas.
                    </p>

                    <x-ui.button type="submit" class="w-full">Kirim dokumen</x-ui.button>
                </form>

            @elseif ($nomorAktif)
                <h2 class="mt-7 text-xl font-semibold">Masukkan kode verifikasi</h2>
                <p class="mt-2 text-base leading-6 text-muted">
                    Kode 6 angka telah dikirim ke <strong class="text-ink">{{ $nomorAktif }}</strong>
                    dan berlaku 5 menit.
                </p>

                <form method="POST" action="{{ route('verifikasi.otp.cek') }}" class="mt-5 grid gap-4">
                    @csrf
                    <input type="hidden" name="nomor" value="{{ $nomorAktif }}">

                    <x-ui.input
                        id="kode"
                        name="kode"
                        type="text"
                        label="Kode verifikasi"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        maxlength="7"
                        required
                        autofocus
                        placeholder="123456"
                        class="text-lg tracking-widest"
                    />

                    <x-ui.button type="submit" class="w-full">Verifikasi</x-ui.button>
                </form>

                <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4">
                    <form method="POST" action="{{ route('verifikasi.otp.kirim') }}">
                        @csrf
                        <input type="hidden" name="nomor" value="{{ $nomorAktif }}">
                        <button type="submit" class="min-h-11 rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                            Kirim ulang kode
                        </button>
                    </form>

                    <a href="{{ route('verifikasi.show', ['ganti' => 1]) }}" class="flex min-h-11 items-center rounded-control px-2 text-base text-muted underline underline-offset-2 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">
                        Gunakan nomor lain
                    </a>
                </div>
            @else
                <p class="mt-3 max-w-prose text-base leading-6 text-muted">
                    @if ($pakaiOtp)
                        Kami akan mengirim kode 6 angka ke WhatsApp Anda untuk memastikan nomor ini milik Anda.
                    @else
                        Masukkan nomor WhatsApp yang aktif. Nomor ini dipakai untuk menghubungi Anda setelah lamaran diterima.
                    @endif
                </p>

                <form method="POST" action="{{ route('verifikasi.otp.kirim') }}" class="mt-5 grid gap-4">
                    @csrf
                    <x-ui.input
                        id="nomor"
                        name="nomor"
                        type="tel"
                        label="Nomor WhatsApp"
                        :value="old('nomor')"
                        required
                        autofocus
                        placeholder="0812 3456 7890"
                    />
                    <x-ui.button type="submit" class="w-full">{{ $pakaiOtp ? 'Kirim kode' : 'Lanjut' }}</x-ui.button>
                </form>
            @endif

            <div class="mt-8 border-t border-line pt-3">
                <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center rounded-control text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke beranda</a>
            </div>
        </x-ui.card>
    </main>

    <x-site-footer />
</body>
</html>
