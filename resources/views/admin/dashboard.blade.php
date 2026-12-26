<x-admin-layout title="Dashboard">
    <x-ui.page-header title="Dashboard Admin" :description="'Masuk sebagai '.auth('admin')->user()->name" />

    <section id="perlu-ditangani" class="scroll-mt-4 space-y-3">
        <h2 class="text-xl font-semibold">Perlu ditangani</h2>
        @if ($perluDitangani !== [])
            <ul class="space-y-2">
                @foreach ($perluDitangani as $tugas)
                    <li class="relative flex items-center gap-4 rounded-card border bg-surface p-4 focus-within:border-brand hover:border-brand {{ $tugas['mendesak'] ? 'border-danger' : 'border-line' }}">
                        <span class="grid size-11 shrink-0 place-items-center rounded-full {{ $tugas['mendesak'] ? 'bg-danger-soft text-danger' : 'bg-brand-soft text-brand-strong' }}"><x-icon :name="$tugas['ikon']" /></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                                <a href="{{ $tugas['tautan'] }}" class="font-bold outline-none after:absolute after:inset-0 after:rounded-card focus-visible:after:outline-2 focus-visible:after:outline-brand">{{ $tugas['judul'] }}</a>
                                @if ($tugas['mendesak'])
                                    <x-ui.badge variant="danger">Prioritas tinggi</x-ui.badge>
                                @endif
                            </div>
                            <p class="text-sm text-muted">{{ $tugas['rincian'] }}. Masuk {{ $tugas['sejak']->diffForHumans() }}</p>
                        </div>
                        <x-icon name="right" class="text-muted" />
                    </li>
                @endforeach
            </ul>
        @else
            <x-ui.empty-state title="Semua sudah ditangani" description="Pengajuan verifikasi, laporan, dan tiket baru akan tampil di sini." />
        @endif
    </section>

    <section class="space-y-3">
        <h2 class="text-xl font-semibold">Ringkasan</h2>
        <ul class="grid grid-cols-2 gap-3 lg:grid-cols-3">
            @foreach ($kartu as $k)
                <li class="relative rounded-card border border-line bg-surface p-4 focus-within:border-brand sm:p-5 {{ $k['tautan'] ? 'hover:border-brand' : '' }}">
                    <p class="text-3xl font-extrabold tabular-nums">{{ $k['nilai'] }}</p>
                    @if ($k['tautan'])
                        <a href="{{ $k['tautan'] }}" class="font-bold text-brand outline-none after:absolute after:inset-0 after:rounded-card focus-visible:after:outline-2 focus-visible:after:outline-brand">{{ $k['judul'] }}</a>
                    @else
                        <p class="font-bold">{{ $k['judul'] }}</p>
                    @endif
                    <p class="mt-1 text-sm leading-5 text-muted">{{ $k['keterangan'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>
</x-admin-layout>
