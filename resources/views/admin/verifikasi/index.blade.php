<x-admin-layout title="Antrean Verifikasi">
    <section>
        <x-ui.page-header title="Antrean Verifikasi">
            <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kembali ke dashboard</a>
        </x-ui.page-header>

        @if (session('status'))
            <x-ui.alert class="mt-5" variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        <nav class="mt-5 flex flex-wrap gap-2" aria-label="Filter status">
            @foreach ($tab as $kode => $label)
                <a href="{{ route('admin.verifikasi.index', ['status' => $kode]) }}"
                   aria-current="{{ $filter === $kode ? 'page' : 'false' }}"
                   class="flex min-h-11 items-center rounded-control border px-3 text-sm font-medium transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand {{ $filter === $kode ? 'border-brand bg-brand text-surface' : 'border-line bg-surface text-muted hover:bg-paper hover:text-ink' }}">
                    {{ $label }} ({{ $jumlah[$kode] }})
                </a>
            @endforeach
        </nav>

        @if ($pengajuan->isEmpty())
            <div class="mt-5">
                <x-ui.empty-state title="Tidak ada pengajuan pada kategori ini." />
            </div>
        @else
            <x-ui.responsive-table class="mt-5">
                <x-slot:desktop>
                    <table class="w-full table-fixed border-collapse text-left text-base">
                        <thead class="border-b border-line text-sm text-muted">
                            <tr>
                                <th scope="col" class="w-1/5 py-3 pr-3 font-medium">Pengguna</th>
                                <th scope="col" class="w-1/6 py-3 pr-3 font-medium">Peran</th>
                                <th scope="col" class="w-1/5 py-3 pr-3 font-medium">Nomor WhatsApp</th>
                                <th scope="col" class="w-1/6 py-3 pr-3 font-medium">Dikirim</th>
                                <th scope="col" class="w-1/6 py-3 pr-3 font-medium">Status</th>
                                <th scope="col" class="py-3 font-medium"><span class="sr-only">Tindakan</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($pengajuan as $p)
                                @php
                                    $badgeVariant = match ($p->status->value) {
                                        'pending' => 'warning',
                                        'verified' => 'success',
                                        'rejected' => 'danger',
                                    };
                                @endphp
                                <tr>
                                    <td class="break-words py-3 pr-3 font-medium">{{ $p->user->name }}</td>
                                    <td class="break-words py-3 pr-3">{{ $p->user->role?->value === 'employer' ? 'Pemberi Kerja' : 'Pencari Kerja' }}</td>
                                    <td class="break-all py-3 pr-3">{{ $p->phone_number }}</td>
                                    <td class="py-3 pr-3" title="{{ $p->submitted_at->format('d/m/Y H:i') }}">{{ $p->submitted_at->diffForHumans() }}</td>
                                    <td class="py-3 pr-3"><x-ui.badge :variant="$badgeVariant">{{ $p->status->label() }}</x-ui.badge></td>
                                    <td class="py-3 text-right">
                                        <a href="{{ route('admin.verifikasi.show', $p) }}" class="inline-flex min-h-11 items-center rounded-control px-2 font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Periksa</a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-slot:desktop>

                <x-slot:mobile>
                    <ul class="divide-y divide-line rounded-card bg-surface px-5 shadow-soft">
                        @foreach ($pengajuan as $p)
                            @php
                                $badgeVariant = match ($p->status->value) {
                                    'pending' => 'warning',
                                    'verified' => 'success',
                                    'rejected' => 'danger',
                                };
                            @endphp
                            <li class="grid gap-2 py-4">
                                <h2 class="text-lg font-semibold">{{ $p->user->name }}</h2>
                                <p class="text-sm text-muted">{{ $p->user->role?->value === 'employer' ? 'Pemberi Kerja' : 'Pencari Kerja' }}</p>
                                <p class="break-all text-base">{{ $p->phone_number }}</p>
                                <p class="text-sm text-muted" title="{{ $p->submitted_at->format('d/m/Y H:i') }}">{{ $p->submitted_at->diffForHumans() }}</p>
                                <div><x-ui.badge :variant="$badgeVariant">{{ $p->status->label() }}</x-ui.badge></div>
                                <a href="{{ route('admin.verifikasi.show', $p) }}" class="inline-flex min-h-11 items-center rounded-control px-2 font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Periksa</a>
                            </li>
                        @endforeach
                    </ul>
                </x-slot:mobile>
            </x-ui.responsive-table>

            <x-ui.pagination class="mt-5" :paginator="$pengajuan" />
        @endif
    </section>
</x-admin-layout>
