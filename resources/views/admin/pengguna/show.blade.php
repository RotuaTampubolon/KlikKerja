<x-admin-layout :title="$user->name">
    <section class="rounded-card border border-line bg-surface p-5 shadow-soft">
        <a href="{{ route('admin.users.index') }}" class="inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">&larr; Kembali</a>
        <h1 class="mt-2 text-2xl font-semibold">{{ $user->name }}</h1>
        <p class="mt-1 break-all text-base text-muted">{{ $user->email }}</p>

        <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-line pt-4 text-base">
            <span>{{ $user->role?->label() ?? 'Belum memilih peran' }}</span>
            <x-verification-badge :status="$user->verification_status" />
            <span>
                Status akun:
                @if ($restriction?->type === \App\Enums\SanctionType::Ban)
                    <x-ui.badge variant="danger">Diblokir</x-ui.badge>
                @elseif ($restriction)
                    <x-ui.badge variant="warning">
                        Ditangguhkan{{ $restriction->expires_at ? ' sampai '.$restriction->expires_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i').' WIB' : '' }}
                    </x-ui.badge>
                @else
                    <x-ui.badge variant="success">Aktif</x-ui.badge>
                @endif
            </span>
        </div>

        <dl class="mt-4 grid gap-4 border-t border-line pt-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                'Nomor WhatsApp' => $user->whatsapp_number ? '+'.$user->whatsapp_number : 'Belum ada',
                'Bergabung' => $user->created_at->translatedFormat('j F Y'),
                ...match ($user->role) {
                    \App\Enums\Role::Employer => ['Lowongan dibuat' => $jumlahLowongan, 'Lamaran masuk' => $jumlahLamaran],
                    \App\Enums\Role::Seeker => ['Lamaran dikirim' => $jumlahLamaran],
                    default => [],
                },
            ] as $label => $nilai)
                <div>
                    <dt class="text-sm text-muted">{{ $label }}</dt>
                    <dd class="mt-0.5 text-base font-medium">{{ $nilai }}</dd>
                </div>
            @endforeach
        </dl>
    </section>

    @if ($profil = $user->employerProfile)
        <section class="mt-5 rounded-card border border-line bg-surface p-5 shadow-soft">
            <h2 class="text-xl font-semibold">Profil pemberi kerja</h2>
            <p class="mt-3 text-base font-medium">{{ $profil->display_name }}</p>
            <p class="text-base text-muted">{{ collect([$profil->account_type?->label(), $wilayah?->label()])->filter()->join(' di ') }}</p>
            @if ($profil->additional_info)
                <p class="mt-2 max-w-prose whitespace-pre-line wrap-anywhere text-base leading-6">{{ $profil->additional_info }}</p>
            @endif
        </section>
    @elseif ($profil = $user->seekerProfile)
        <section class="mt-5 rounded-card border border-line bg-surface p-5 shadow-soft">
            <h2 class="text-xl font-semibold">Profil pencari kerja</h2>
            <p class="mt-3 max-w-prose whitespace-pre-line wrap-anywhere text-base leading-6">{{ $profil->summary ?: 'Belum menulis tentang diri.' }}</p>
            <h3 class="mt-4 text-base font-semibold">Pengalaman kerja</h3>
            <ul class="mt-1 divide-y divide-line">
                @forelse ($profil->workExperiences as $pengalaman)
                    <li class="py-2 text-base">
                        {{ $pengalaman->title }}{{ $pengalaman->workplace ? ', '.$pengalaman->workplace : '' }}
                        @if ($pengalaman->started_at)
                            <span class="block text-sm text-muted">{{ $pengalaman->started_at?->translatedFormat('M Y') }} sampai {{ $pengalaman->ended_at?->translatedFormat('M Y') ?? 'sekarang' }}</span>
                        @endif
                        @if ($pengalaman->description)
                            <span class="block max-w-prose whitespace-pre-line wrap-anywhere text-sm leading-6">{{ $pengalaman->description }}</span>
                        @endif
                    </li>
                @empty
                    <li class="py-2 text-base text-muted">Belum ada pengalaman kerja.</li>
                @endforelse
            </ul>
        </section>
    @endif

    @if ($user->deletion_requested_at)
        <section class="mt-5 rounded-card border border-danger/30 bg-surface p-5 shadow-soft">
            <h2 class="text-xl font-semibold text-danger">Permintaan hapus akun</h2>
            <p class="mt-2 max-w-prose text-base leading-6 text-muted">
                Diajukan pemilik akun pada {{ $user->deletion_requested_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB.
                Yang ikut terhapus: {{ $jumlahLowongan }} lowongan, {{ $jumlahLamaran }} lamaran, profil, dan dokumen identitas. Tindakan ini tidak bisa dibatalkan.
            </p>
            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="mt-4"
                  onsubmit="return confirm('Hapus akun ini selamanya? Datanya tidak bisa dikembalikan.')">
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="danger" class="w-full sm:w-fit">Hapus akun permanen</x-ui.button>
            </form>
        </section>
    @endif

    {{-- Terlipat supaya ringkas. Terbuka sendiri kalau isiannya ditolak, supaya pesannya terlihat. --}}
    <section class="mt-5 divide-y divide-line rounded-card border border-line bg-surface px-5 shadow-soft">
        <details name="tindakan" @if (old('form') === 'warn') open @endif>
            <summary class="min-h-14 cursor-pointer content-center text-lg font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><h2 class="inline">Beri peringatan</h2></summary>
            <form method="POST" action="{{ route('admin.users.warn', $user) }}" class="grid max-w-xl content-start gap-3 pb-5">
                @csrf
                <input type="hidden" name="form" value="warn">
                <x-ui.textarea id="warn-reason" name="reason" :pakai-isian-lama="old('form') === 'warn'" label="Alasan" rows="2" maxlength="500" required />
                <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Kirim peringatan</x-ui.button>
            </form>
        </details>

        @if (! $restriction)
            <details name="tindakan" @if (old('form') === 'suspend') open @endif>
                <summary class="min-h-14 cursor-pointer content-center text-lg font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><h2 class="inline">Tangguhkan akun</h2></summary>
                <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="grid max-w-xl content-start gap-3 pb-5">
                    @csrf
                    <input type="hidden" name="form" value="suspend">
                    <x-ui.textarea id="suspend-reason" name="reason" :pakai-isian-lama="old('form') === 'suspend'" label="Alasan" rows="2" maxlength="500" required />
                    <x-ui.input id="days" name="days" type="number" label="Lama (hari)" min="1" max="365" required />
                    <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">Tangguhkan</x-ui.button>
                </form>
            </details>
        @endif

        @if ($restriction?->type !== \App\Enums\SanctionType::Ban)
            <details name="tindakan" @if (old('form') === 'ban') open @endif>
                <summary class="min-h-14 cursor-pointer content-center text-lg font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><h2 class="inline">Blokir akun</h2></summary>
                <form method="POST" action="{{ route('admin.users.ban', $user) }}" class="grid max-w-xl content-start gap-3 pb-5"
                      onsubmit="return confirm('Blokir akun ini?')">
                    @csrf
                    <input type="hidden" name="form" value="ban">
                    <x-ui.textarea id="ban-reason" name="reason" :pakai-isian-lama="old('form') === 'ban'" label="Alasan" rows="2" maxlength="500" required />
                    <x-ui.button type="submit" variant="danger" class="w-full sm:w-fit">Blokir</x-ui.button>
                </form>
            </details>
        @endif

        @if ($restriction)
            <details name="tindakan" @if (old('form') === 'restore') open @endif>
                <summary class="min-h-14 cursor-pointer content-center text-lg font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><h2 class="inline">Pulihkan akun</h2></summary>
                <form method="POST" action="{{ route('admin.users.restore', $user) }}" class="grid max-w-xl content-start gap-3 pb-5">
                    @csrf
                    <input type="hidden" name="form" value="restore">
                    <x-ui.textarea id="restore-reason" name="reason" :pakai-isian-lama="old('form') === 'restore'" label="Alasan pemulihan" rows="2" maxlength="500" required />
                    <x-ui.button type="submit" class="w-full sm:w-fit">Pulihkan</x-ui.button>
                </form>
            </details>
        @endif

        <details name="tindakan" @if (old('form') === 'contact') open @endif>
            <summary class="min-h-14 cursor-pointer content-center text-lg font-semibold focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><h2 class="inline">{{ $user->contact_restricted_at ? 'Pulihkan akses kontak' : 'Batasi akses kontak' }}</h2></summary>
            <form method="POST" action="{{ route('admin.users.contact-restriction', $user) }}" class="grid max-w-xl content-start gap-3 pb-5">
                @csrf
                <input type="hidden" name="form" value="contact">
                <p class="text-base text-muted">
                    {{ $user->contact_restricted_at
                        ? 'Pengguna ini sedang tidak dapat membuka kontak pihak lain.'
                        : 'Pengguna tidak dapat membuka kontak pihak lain, walau lamarannya diterima.' }}
                </p>
                @if ($pembatasanKontak)
                    <p class="text-base">
                        Alasan: {{ $pembatasanKontak->meta['reason'] ?? '-' }}
                        <span class="block text-sm text-muted">{{ $pembatasanKontak->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB oleh {{ $pembatasanKontak->actor?->name ?? '(Admin dihapus)' }}</span>
                    </p>
                @endif
                <x-ui.textarea id="contact-reason" name="reason" :pakai-isian-lama="old('form') === 'contact'" label="Alasan" rows="2" maxlength="500" required />
                <x-ui.button type="submit" variant="secondary" class="w-full sm:w-fit">{{ $user->contact_restricted_at ? 'Pulihkan akses' : 'Batasi akses' }}</x-ui.button>
            </form>
        </details>
    </section>

    <section class="mt-5 rounded-card border border-line bg-surface p-5 shadow-soft">
        <h2 class="text-xl font-semibold">Riwayat sanksi</h2>
        <ul class="mt-4 divide-y divide-line">
            @forelse ($sanctions as $sanction)
                <li class="grid gap-1 py-4 first:pt-0 last:pb-0">
                    <p class="text-base font-semibold">
                        {{ $sanction->type->label() }}
                        @if ($sanction->expires_at)
                            <span class="font-normal text-muted">(sampai {{ $sanction->expires_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB)</span>
                        @endif
                    </p>
                    <p class="text-base leading-6">{{ $sanction->reason }}</p>
                    <p class="text-sm text-muted">
                        {{ $sanction->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB
                        oleh {{ $sanction->admin?->name ?? '(Admin dihapus)' }}
                    </p>
                </li>
            @empty
                <li class="py-4 text-base text-muted">Belum ada sanksi.</li>
            @endforelse
        </ul>
    </section>
</x-admin-layout>
