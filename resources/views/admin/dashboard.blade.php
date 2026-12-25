<x-admin-layout title="Dashboard">
    <section>
        <x-ui.page-header
            title="Dashboard Admin"
            :description="'Masuk sebagai '.auth('admin')->user()->name"
        />
        <a href="{{ route('admin.users.index') }}" class="mt-4 inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kelola pengguna</a>

        <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" aria-label="Ringkasan">
            @foreach ($kartu as $k)
                <x-ui.card>
                    <p class="text-base text-muted">{{ $k['judul'] }}</p>
                    @if ($k['nilai'] === null)
                        <p class="mt-2 text-lg font-semibold text-muted">Belum tersedia</p>
                    @else
                        <p class="mt-2 text-3xl font-semibold">{{ $k['nilai'] }}</p>
                    @endif
                    <p class="mt-2 text-sm leading-5 text-muted">{{ $k['keterangan'] }}</p>
                    @if ($k['tautan'])
                        <a href="{{ $k['tautan'] }}" class="mt-3 inline-flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Buka</a>
                    @endif
                </x-ui.card>
            @endforeach
        </section>
    </section>
</x-admin-layout>
