<x-admin-layout title="Dashboard Admin">
    <section class="rounded-xl bg-white p-6 shadow">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                {{-- Tulisan "Dashboard Admin" dan "Masuk sebagai" dipertahankan dari versi Rotua: test miliknya memeriksanya --}}
                <h1 class="text-xl font-bold text-gray-900">Dashboard Admin</h1>
                {{-- auth('admin')->user() = Admin yang sedang login --}}
                <p class="mt-1 text-sm text-gray-600">Masuk sebagai <span class="font-medium text-gray-900">{{ auth('admin')->user()->name }}</span></p>
            </div>
            <a href="{{ route('admin.users.index') }}"
               class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 transition-colors">
                Kelola pengguna
            </a>
        </div>

        {{-- Kartu ringkasan. $kartu disusun oleh DashboardStatistik, view hanya menampilkan. --}}
        <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Ringkasan">
            @foreach ($kartu as $k)
                <div class="flex flex-col justify-between rounded-xl border border-gray-200 bg-gray-50/70 p-5">
                    <div>
                        <p class="text-sm font-medium text-gray-600">{{ $k['judul'] }}</p>

                        @if ($k['nilai'] === null)
                            {{-- NULL = data belum tersedia. Bukan 0, supaya tidak menyesatkan. --}}
                            <p class="mt-2 text-lg font-semibold text-gray-400">Belum tersedia</p>
                        @else
                            <p class="mt-2 text-3xl font-bold text-gray-900">{{ $k['nilai'] }}</p>
                        @endif

                        <p class="mt-1.5 text-xs text-gray-500">{{ $k['keterangan'] }}</p>
                    </div>

                    {{-- Tautan hanya muncul jika halaman rinciannya sudah ada --}}
                    @if ($k['tautan'])
                        <a href="{{ $k['tautan'] }}" class="mt-4 inline-flex items-center text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline">
                            Buka &rarr;
                        </a>
                    @endif
                </div>
            @endforeach
        </section>
    </section>
</x-admin-layout>