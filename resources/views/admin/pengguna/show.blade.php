<x-admin-layout :title="$user->name">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <a href="{{ route('admin.users.index') }}" class="hover:text-gray-700">Pengguna</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">{{ $user->name }}</span>
    </nav>

    <section class="rounded-xl bg-white p-6 shadow">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="mt-0.5 text-sm text-gray-600">{{ $user->email }}</p>
            </div>
            <a href="{{ route('admin.users.index') }}"
               class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-xs sm:text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                &larr; Kembali
            </a>
        </div>

        <div class="mt-4 flex flex-wrap items-center gap-3 border-t border-gray-100 pt-4 text-sm">
            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-700">
                {{ $user->role?->label() ?? 'Belum memilih peran' }}
            </span>
            <x-verification-badge :status="$user->verification_status" />
            <span class="text-gray-700">
                Status akun:
                @if ($restriction?->type === \App\Enums\SanctionType::Ban)
                    <strong class="text-red-700">Diblokir</strong>
                @elseif ($restriction)
                    <strong class="text-amber-700">
                        Ditangguhkan{{ $restriction->expires_at ? ' sampai '.$restriction->expires_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i').' WIB' : '' }}
                    </strong>
                @else
                    <strong class="text-green-700">Aktif</strong>
                @endif
            </span>
        </div>
    </section>

    {{-- Aksi. Tiap form hanya tampil kalau aksinya memang berlaku untuk status akun saat ini. --}}
    <section class="grid gap-4 md:grid-cols-2">
        <form method="POST" action="{{ route('admin.users.warn', $user) }}" class="space-y-3 rounded-xl bg-white p-5 shadow">
            @csrf
            <h2 class="font-semibold text-gray-900">Beri peringatan</h2>
            <textarea name="reason" rows="2" required maxlength="500" placeholder="Alasan peringatan"
                      class="w-full rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"></textarea>
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                Kirim peringatan
            </button>
        </form>

        @if (! $restriction)
            <form method="POST" action="{{ route('admin.users.suspend', $user) }}" class="space-y-3 rounded-xl bg-white p-5 shadow">
                @csrf
                <h2 class="font-semibold text-gray-900">Tangguhkan akun</h2>
                <textarea name="reason" rows="2" required maxlength="500" placeholder="Alasan penangguhan"
                          class="w-full rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500"></textarea>
                <input type="number" name="days" min="1" max="365" required placeholder="Lama penangguhan (hari)"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
                <button type="submit"
                        class="rounded-lg bg-amber-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-amber-700 transition-colors">
                    Tangguhkan
                </button>
            </form>
        @endif

        @if ($restriction?->type !== \App\Enums\SanctionType::Ban)
            <form method="POST" action="{{ route('admin.users.ban', $user) }}" class="space-y-3 rounded-xl border border-red-100 bg-white p-5 shadow"
                  onsubmit="return confirm('Blokir akun ini?')">
                @csrf
                <h2 class="font-semibold text-red-700">Blokir akun</h2>
                <textarea name="reason" rows="2" required maxlength="500" placeholder="Alasan pemblokiran"
                          class="w-full rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-red-500 focus:outline-none focus:ring-1 focus:ring-red-500"></textarea>
                <button type="submit"
                        class="rounded-lg bg-red-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-red-700 transition-colors">
                    Blokir
                </button>
            </form>
        @endif

        @if ($restriction)
            <form method="POST" action="{{ route('admin.users.restore', $user) }}" class="space-y-3 rounded-xl border border-green-100 bg-white p-5 shadow">
                @csrf
                <h2 class="font-semibold text-green-700">Pulihkan akun</h2>
                <textarea name="reason" rows="2" required maxlength="500" placeholder="Alasan pemulihan"
                          class="w-full rounded-lg border border-gray-300 p-2.5 text-sm text-gray-900 placeholder:text-gray-400 focus:border-green-500 focus:outline-none focus:ring-1 focus:ring-green-500"></textarea>
                <button type="submit"
                        class="rounded-lg bg-green-600 px-3.5 py-2 text-sm font-medium text-white hover:bg-green-700 transition-colors">
                    Pulihkan
                </button>
            </form>
        @endif
    </section>

    <section class="rounded-xl bg-white p-6 shadow">
        <h2 class="text-lg font-semibold text-gray-900">Riwayat sanksi</h2>
        <ul class="mt-4 space-y-3 text-sm">
            @forelse ($sanctions as $sanction)
                <li class="rounded-lg border border-gray-200 bg-gray-50 p-3.5">
                    <p class="font-medium text-gray-900">
                        <strong>{{ $sanction->type->label() }}</strong>
                        @if ($sanction->expires_at)
                            <span class="font-normal text-gray-500">(sampai {{ $sanction->expires_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB)</span>
                        @endif
                    </p>
                    <p class="mt-1 text-gray-700">{{ $sanction->reason }}</p>
                    <p class="mt-1.5 text-xs text-gray-500">
                        {{ $sanction->created_at->timezone('Asia/Jakarta')->translatedFormat('d M Y, H.i') }} WIB
                        oleh {{ $sanction->admin?->name ?? '(Admin dihapus)' }}
                    </p>
                </li>
            @empty
                <li class="rounded-lg border border-dashed border-gray-300 bg-gray-50 p-4 text-center text-gray-500">
                    Belum ada sanksi.
                </li>
            @endforelse
        </ul>
    </section>
</x-admin-layout>