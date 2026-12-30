{{-- Kartu data akun di halaman profil. Hanya tampil untuk pemilik akun. --}}
@props(['user', 'peran', 'angka', 'tautan', 'teksTautan'])

@php
    $ajakan = match ($user->verification_status) {
        \App\Enums\VerificationStatus::Verified, \App\Enums\VerificationStatus::Pending => null,
        \App\Enums\VerificationStatus::Rejected => 'Ajukan verifikasi ulang',
        default => 'Verifikasi identitas',
    };
@endphp

<x-ui.card>
    <div class="flex items-center gap-4">
        <x-avatar :user="$user" class="size-16 text-2xl" />
        <div class="min-w-0">
            <h1 class="wrap-anywhere text-2xl font-semibold tracking-tight">{{ $user->name }}</h1>
            <p class="mt-1 text-base text-muted">{{ $peran }}</p>
        </div>
    </div>

    <div class="mt-4"><x-verification-badge :status="$user->verification_status" /></div>
    @if ($ajakan)
        <x-ui.button href="{{ route('verifikasi.show') }}" class="mt-3 w-full">{{ $ajakan }}</x-ui.button>
    @endif

    <dl class="mt-5 grid gap-4 border-t border-line pt-5">
        <div>
            <dt class="text-sm text-muted">Email</dt>
            <dd class="mt-0.5 wrap-anywhere text-base">{{ $user->email }}</dd>
        </div>
        <div>
            <dt class="text-sm text-muted">Nomor WhatsApp</dt>
            <dd class="mt-0.5 text-base">{{ $user->whatsapp_number ? '+'.$user->whatsapp_number : 'Tersimpan setelah verifikasi disetujui' }}</dd>
        </div>
        <div>
            <dt class="text-sm text-muted">Bergabung sejak</dt>
            <dd class="mt-0.5 text-base">{{ $user->created_at->translatedFormat('F Y') }}</dd>
        </div>
    </dl>
    <x-ui.button href="{{ route('settings.show') }}" variant="secondary" class="mt-5 w-full">Ubah data akun</x-ui.button>

    <dl class="mt-5 grid grid-cols-2 gap-4 border-t border-line pt-5">
        @foreach ($angka as $label => $jumlah)
            <div>
                <dt class="text-sm text-muted">{{ $label }}</dt>
                <dd class="mt-0.5 text-2xl font-semibold">{{ $jumlah }}</dd>
            </div>
        @endforeach
    </dl>
    <a href="{{ route($tautan) }}" class="mt-2 inline-flex min-h-11 items-center rounded-control text-base font-medium text-brand underline underline-offset-4 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $teksTautan }}</a>
</x-ui.card>
