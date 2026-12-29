<x-admin-layout title="Dashboard">
    @php
        // Garis SVG dari sederet angka: x 0-100, y 0-100 (0 = atas).
        $garis = fn (array $angka, int $puncak) => collect(array_values($angka))
            ->map(fn (int $n, int $i) => ($i === 0 ? 'M' : 'L').round($i * 100 / (count($angka) - 1), 2).' '.round(100 - $n * 100 / $puncak, 2))
            ->implode('');

        // Sumbu tegak selalu 4 langkah bilangan bulat.
        $langkah = max(1, (int) ceil(max(max(array_column($harian, 'lowongan')), max(array_column($harian, 'lamaran'))) / 4));
        $puncak = $langkah * 4;
        $adaData = array_sum(array_column($harian, 'lowongan')) + array_sum(array_column($harian, 'lamaran')) > 0;
        $terbanyak = max([1, ...array_column($kategori, 'jumlah')]);
    @endphp

    <x-ui.page-header title="Dashboard Admin" :description="'Masuk sebagai '.auth('admin')->user()->name" />

    <section>
        <h2 class="sr-only">Ringkasan</h2>
        <ul class="grid grid-cols-2 gap-3 xl:grid-cols-4">
            @foreach ($kartu as $k)
                <li class="relative rounded-card border border-line bg-surface p-4 focus-within:border-brand {{ $k['tautan'] ? 'hover:border-brand' : '' }}">
                    <span class="grid size-10 shrink-0 place-items-center rounded-control bg-brand-soft text-brand-strong"><x-icon :name="$k['ikon']" /></span>
                    @if ($k['tautan'])
                        <a href="{{ $k['tautan'] }}" class="mt-3 block font-semibold text-brand outline-none after:absolute after:inset-0 after:rounded-card focus-visible:after:outline-2 focus-visible:after:outline-brand">{{ $k['judul'] }}</a>
                    @else
                        <p class="mt-3 font-semibold">{{ $k['judul'] }}</p>
                    @endif
                    <p class="flex flex-wrap items-baseline gap-x-3">
                        <span class="text-3xl font-extrabold tabular-nums">{{ $k['nilai'] }}</span>
                        <span class="text-sm font-semibold {{ $k['baru'] > 0 ? 'text-brand' : 'text-muted' }}">{{ $k['baru'] > 0 ? "+{$k['baru']}" : 'Tidak ada yang baru' }} dalam 7 hari</span>
                    </p>
                    <p class="mt-1 text-sm leading-5 text-muted">{{ $k['keterangan'] }}</p>
                </li>
            @endforeach
        </ul>
    </section>

    <div class="grid gap-3 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section class="rounded-card border border-line bg-surface p-4 sm:p-5">
            <div class="flex flex-wrap items-start justify-between gap-x-6 gap-y-2">
                <div>
                    <h2 class="text-lg font-semibold">Lowongan dan lamaran masuk</h2>
                    <p class="text-sm text-muted">30 hari terakhir</p>
                </div>
                <ul class="flex gap-4 text-sm">
                    <li class="flex items-center gap-2"><svg width="24" height="8" aria-hidden="true"><path d="M0 4H24" stroke="#17693a" stroke-width="2" /></svg>Lamaran</li>
                    <li class="flex items-center gap-2"><svg width="24" height="8" aria-hidden="true"><path d="M0 4H24" stroke="#b57a00" stroke-width="2" stroke-dasharray="3 3" /></svg>Lowongan</li>
                </ul>
            </div>
            @if ($adaData)
                <div data-grafik="{{ json_encode($harian) }}" class="mt-5" aria-hidden="true">
                    <div class="flex gap-2">
                        <div class="flex h-52 flex-col justify-between text-right text-xs leading-none text-muted tabular-nums">
                            @for ($i = 4; $i >= 0; $i--)
                                <span class="-my-1.5">{{ $i * $langkah }}</span>
                            @endfor
                        </div>
                        <div data-grafik-bidang class="relative h-52 min-w-0 flex-1 touch-pan-y">
                            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="absolute inset-0 size-full overflow-visible">
                                @for ($i = 0; $i <= 4; $i++)
                                    <path d="M0 {{ $i * 25 }}H100" class="stroke-line" vector-effect="non-scaling-stroke" />
                                @endfor
                                <path d="{{ $garis(array_column($harian, 'lamaran'), $puncak) }}" fill="none" stroke="#17693a" stroke-width="2" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
                                <path d="{{ $garis(array_column($harian, 'lowongan'), $puncak) }}" fill="none" stroke="#b57a00" stroke-width="2" stroke-dasharray="3 3" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
                            </svg>
                            <div data-grafik-garis hidden class="pointer-events-none absolute inset-y-0 w-px bg-muted"></div>
                            <div data-grafik-info hidden class="pointer-events-none absolute top-0 whitespace-nowrap rounded-control border border-line bg-surface px-3 py-2 text-sm shadow-soft"></div>
                        </div>
                    </div>
                    <div class="mt-2 flex justify-between pl-6 text-xs text-muted">
                        <span>{{ $harian[0]['label'] }}</span><span>{{ $harian[15]['label'] }}</span><span>{{ $harian[29]['label'] }}</span>
                    </div>
                </div>
                <details class="mt-3 text-sm">
                    <summary class="inline-flex min-h-11 cursor-pointer items-center font-semibold text-brand underline underline-offset-4">Lihat sebagai tabel</summary>
                    <table class="w-full text-left">
                        <thead class="text-muted"><tr><th scope="col" class="py-1 font-semibold">Tanggal</th><th scope="col" class="py-1 text-right font-semibold">Lamaran</th><th scope="col" class="py-1 text-right font-semibold">Lowongan</th></tr></thead>
                        <tbody>
                            @foreach (array_filter($harian, fn ($h) => $h['lamaran'] + $h['lowongan'] > 0) as $h)
                                <tr class="border-t border-line"><th scope="row" class="py-1 font-normal">{{ $h['label'] }}</th><td class="py-1 text-right tabular-nums">{{ $h['lamaran'] }}</td><td class="py-1 text-right tabular-nums">{{ $h['lowongan'] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                    <p class="mt-2 text-muted">Hari tanpa lowongan dan lamaran tidak ditulis.</p>
                </details>
            @else
                <p class="py-16 text-center text-muted">Belum ada lowongan atau lamaran dalam 30 hari terakhir.</p>
            @endif
        </section>

        <section class="rounded-card border border-line bg-surface p-4 sm:p-5">
            <h2 class="text-lg font-semibold">Lowongan per kategori</h2>
            <p class="text-sm text-muted">Yang sedang tampil</p>
            @if ($kategori !== [])
                <ul class="mt-4 space-y-3 text-sm">
                    @foreach ($kategori as $k)
                        <li>
                            <div class="flex justify-between gap-3"><span class="min-w-0 break-words">{{ $k['nama'] }}</span><span class="font-semibold tabular-nums">{{ $k['jumlah'] }}</span></div>
                            <div class="mt-1 h-2.5 rounded-r-sm bg-[#17693a]" style="width: {{ round($k['jumlah'] * 100 / $terbanyak) }}%"></div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="py-16 text-center text-muted">Belum ada lowongan yang tampil.</p>
            @endif
        </section>
    </div>

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_20rem]">
        <section id="perlu-ditangani" class="scroll-mt-4 space-y-3">
            <h2 class="text-xl font-semibold">Perlu ditangani</h2>
            @if ($perluDitangani !== [])
                <ul class="space-y-2">
                    @foreach ($perluDitangani as $tugas)
                        <li class="relative flex items-center gap-4 rounded-card border bg-surface p-4 focus-within:border-brand hover:border-brand {{ $tugas['mendesak'] ? 'border-danger' : 'border-line' }}">
                            <span class="grid size-11 shrink-0 place-items-center rounded-full {{ $tugas['mendesak'] ? 'bg-danger-soft text-danger' : 'bg-brand-soft text-brand-strong' }}"><x-icon :name="$tugas['ikon']" /></span>
                            <div class="min-w-0 flex-1">
                                <a href="{{ $tugas['tautan'] }}" class="font-bold outline-none after:absolute after:inset-0 after:rounded-card focus-visible:after:outline-2 focus-visible:after:outline-brand">{{ $tugas['judul'] }}</a>
                                <p class="break-words text-sm text-muted">{{ $tugas['rincian'] }}</p>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    @if ($tugas['mendesak'])
                                        <x-ui.badge variant="danger">Prioritas tinggi</x-ui.badge>
                                    @endif
                                    <x-ui.badge :variant="$tugas['lama'] ? 'warning' : 'neutral'">Masuk {{ $tugas['sejak']->diffForHumans() }}</x-ui.badge>
                                </div>
                            </div>
                            <x-icon name="right" class="text-muted" />
                        </li>
                    @endforeach
                </ul>
            @else
                <x-ui.empty-state title="Semua sudah ditangani" description="Pengajuan verifikasi, laporan, tiket, dan permintaan hapus akun akan tampil di sini." />
            @endif
        </section>

        <section class="space-y-3">
            <h2 class="text-xl font-semibold">Aktivitas terbaru</h2>
            @if ($aktivitas !== [])
                <ol class="divide-y divide-line rounded-card border border-line bg-surface px-4">
                    @foreach ($aktivitas as $a)
                        <li class="py-3">
                            <p class="font-semibold">{{ $a['judul'] }}</p>
                            <p class="break-words text-sm text-muted">
                                @if ($a['rincian']){{ $a['rincian'] }} &middot; @endif<time datetime="{{ $a['waktu']->toIso8601String() }}">{{ $a['waktu']->diffForHumans() }}</time>
                            </p>
                        </li>
                    @endforeach
                </ol>
            @else
                <x-ui.empty-state title="Belum ada aktivitas" />
            @endif
        </section>
    </div>
</x-admin-layout>
