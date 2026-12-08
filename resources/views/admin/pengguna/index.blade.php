<x-admin-layout title="Pengguna">
    <nav aria-label="Breadcrumb" class="text-xs sm:text-sm text-gray-500">
        <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-700">Dashboard</a>
        <span class="mx-1.5">/</span>
        <span class="font-medium text-gray-900">Pengguna</span>
    </nav>

    <section class="rounded-xl bg-white p-6 shadow">
        <h1 class="text-xl font-bold text-gray-900">Pengguna</h1>
        <p class="mt-1 text-sm text-gray-600">Cari dan kelola akun pencari kerja serta pemberi kerja.</p>

        <form method="GET" action="{{ route('admin.users.index') }}" class="mt-4 flex flex-col gap-2 sm:flex-row">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau email"
                   class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm text-gray-900 placeholder:text-gray-400 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500">
            <button type="submit"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors shrink-0">
                Cari
            </button>
        </form>

        <div class="mt-5 overflow-x-auto rounded-lg border border-gray-200">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-gray-200 bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Nama</th>
                        <th class="px-4 py-3 font-medium">Email</th>
                        <th class="px-4 py-3 font-medium">Peran</th>
                        <th class="px-4 py-3 font-medium">Verifikasi</th>
                        <th class="px-4 py-3 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($users as $user)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                            <td class="px-4 py-3 text-gray-700">{{ $user->role?->label() ?? 'Belum memilih' }}</td>
                            <td class="px-4 py-3"><x-verification-badge :status="$user->verification_status" /></td>
                            <td class="px-4 py-3 text-right">
                                <a href="{{ route('admin.users.show', $user) }}"
                                   class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">Tidak ada pengguna.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $users->links() }}</div>
    </section>
</x-admin-layout>