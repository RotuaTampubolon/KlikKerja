<x-admin-layout title="Pengguna">
    <section>
        <x-ui.page-header title="Pengguna" />

        <form method="GET" action="{{ route('admin.users.index') }}" class="mt-5 grid gap-3 sm:grid-cols-[minmax(0,1fr)_14rem_auto] sm:items-end">
            <x-ui.input
                id="q"
                name="q"
                type="search"
                label="Cari nama atau email"
                :value="$q"
                placeholder="Nama atau email"
            />
            <x-ui.select id="tampilan" name="tampilan" label="Tampilan">
                <option value="">Semua</option>
                <option value="hapus" @selected($tampilan === 'hapus')>Minta dihapus</option>
                <option value="dibatasi" @selected($tampilan === 'dibatasi')>Diblokir atau ditangguhkan</option>
            </x-ui.select>
            <x-ui.button type="submit" class="w-full sm:w-fit">Cari</x-ui.button>
        </form>

        <x-ui.responsive-table class="mt-5">
            <x-slot:desktop>
                <table class="w-full table-fixed border-collapse text-left text-base">
                    <thead class="border-b border-line text-sm text-muted">
                        <tr>
                            <th scope="col" class="w-1/5 py-3 pr-3 font-medium">Nama</th>
                            <th scope="col" class="w-1/4 py-3 pr-3 font-medium">Email</th>
                            <th scope="col" class="w-1/5 py-3 pr-3 font-medium">Peran</th>
                            <th scope="col" class="w-1/5 py-3 pr-3 font-medium">Verifikasi</th>
                            <th scope="col" class="py-3 font-medium"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @forelse ($users as $user)
                            <tr>
                                <td class="break-words py-3 pr-3 font-medium">
                                    {{ $user->name }}
                                    @if ($dibatasi->contains($user->id))
                                        <x-ui.badge variant="warning">Akun dibatasi</x-ui.badge>
                                    @endif
                                    @if ($user->deletion_requested_at)
                                        <x-ui.badge variant="danger">Minta dihapus</x-ui.badge>
                                    @endif
                                </td>
                                <td class="break-all py-3 pr-3 text-muted">{{ $user->email }}</td>
                                <td class="break-words py-3 pr-3">{{ $user->role?->label() ?? 'Belum memilih' }}</td>
                                <td class="py-3 pr-3"><x-verification-badge :status="$user->verification_status" /></td>
                                <td class="py-3 text-right">
                                    <a href="{{ route('admin.users.show', $user) }}" class="inline-flex min-h-11 items-center rounded-control px-2 font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-5 text-muted">Tidak ada pengguna.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-slot:desktop>

            <x-slot:mobile>
                <ul class="divide-y divide-line rounded-card bg-surface px-5 shadow-soft">
                    @forelse ($users as $user)
                        <li class="grid gap-2 py-4">
                            <h2 class="text-lg font-semibold">{{ $user->name }}</h2>
                            <p class="break-all text-sm text-muted">{{ $user->email }}</p>
                            <p class="text-base">{{ $user->role?->label() ?? 'Belum memilih' }}</p>
                            <div class="flex flex-wrap gap-2">
                                <x-verification-badge :status="$user->verification_status" />
                                @if ($dibatasi->contains($user->id))
                                    <x-ui.badge variant="warning">Akun dibatasi</x-ui.badge>
                                @endif
                                @if ($user->deletion_requested_at)
                                    <x-ui.badge variant="danger">Minta dihapus</x-ui.badge>
                                @endif
                            </div>
                            <a href="{{ route('admin.users.show', $user) }}" class="inline-flex min-h-11 items-center rounded-control px-2 font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Detail</a>
                        </li>
                    @empty
                        <li class="py-5">
                            <x-ui.empty-state title="Tidak ada pengguna." />
                        </li>
                    @endforelse
                </ul>
            </x-slot:mobile>
        </x-ui.responsive-table>

        <x-ui.pagination class="mt-5" :paginator="$users" />
    </section>
</x-admin-layout>
