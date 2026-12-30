<x-admin-layout title="Riwayat Moderasi">
    <section>
        <x-ui.page-header
            title="Riwayat Moderasi"
            description="Tinjau tindakan moderasi yang telah dilakukan pada lowongan."
        >
            <a href="{{ route('admin.dashboard') }}" class="flex min-h-11 items-center rounded-control px-2 text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Dashboard</a>
        </x-ui.page-header>

        @if ($moderations->isEmpty())
            <div class="mt-5">
                <x-ui.empty-state
                    title="Belum ada riwayat moderasi"
                    description="Tindakan moderasi pada lowongan akan tercatat dan ditampilkan di sini."
                />
            </div>
        @else
            <x-ui.responsive-table class="mt-5">
                <x-slot:desktop>
                    <table class="w-full table-fixed border-collapse text-left text-base">
                        <thead class="border-b border-line text-sm text-muted">
                            <tr>
                                <th scope="col" class="w-1/5 py-3 pr-3 font-medium">Waktu tindakan</th>
                                <th scope="col" class="w-1/6 py-3 pr-3 font-medium">Tindakan</th>
                                <th scope="col" class="w-1/5 py-3 pr-3 font-medium">Lowongan</th>
                                <th scope="col" class="w-1/4 py-3 pr-3 font-medium">Alasan</th>
                                <th scope="col" class="py-3 font-medium">Admin</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line">
                            @foreach ($moderations as $moderation)
                                <tr class="align-top">
                                    <td class="break-words py-3 pr-3 text-sm text-muted">
                                        {{ $moderation->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H.i') }} WIB
                                    </td>
                                    <td class="break-words py-3 pr-3 font-medium">{{ $moderation->action->label() }}</td>
                                    <td class="break-words py-3 pr-3">@if ($moderation->jobPosting)<a href="{{ route('admin.job-postings.show', $moderation->jobPosting) }}" class="text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $moderation->jobPosting->title }}</a>@else Lowongan tidak tersedia @endif</td>
                                    <td class="break-words py-3 pr-3 text-muted">{{ $moderation->reason }}</td>
                                    <td class="break-words py-3">{{ $moderation->admin?->name ?? 'Admin tidak tersedia' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </x-slot:desktop>
                <x-slot:mobile>
                    <ul class="divide-y divide-line rounded-card bg-surface px-5 shadow-soft">
                        @foreach ($moderations as $moderation)
                            <li class="grid gap-2 py-4">
                                <p class="text-sm text-muted">{{ $moderation->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H.i') }} WIB</p>
                                <p class="text-base font-semibold">{{ $moderation->action->label() }}</p>
                                <p class="text-base">@if ($moderation->jobPosting)<a href="{{ route('admin.job-postings.show', $moderation->jobPosting) }}" class="text-base font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $moderation->jobPosting->title }}</a>@else Lowongan tidak tersedia @endif</p>
                                <p class="text-base leading-6 text-muted">{{ $moderation->reason }}</p>
                                <p class="text-sm text-muted">{{ $moderation->admin?->name ?? 'Admin tidak tersedia' }}</p>
                            </li>
                        @endforeach
                    </ul>
                </x-slot:mobile>
            </x-ui.responsive-table>

            <x-ui.pagination class="mt-5" :paginator="$moderations" />
        @endif
    </section>
</x-admin-layout>
