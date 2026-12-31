<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Notifikasi - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header title="Notifikasi" />

        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        @if ($notifications->isNotEmpty())
            <ul class="space-y-3">
                @foreach ($notifications as $notification)
                    @php
                        $url = $notification->url();
                        [$ikon, $warna] = match ($notification->type) {
                            \App\Enums\NotificationType::NewApplication => ['users', 'bg-info-soft text-info'],
                            \App\Enums\NotificationType::ApplicationAccepted => ['check', 'bg-success-soft text-success'],
                            \App\Enums\NotificationType::VerificationResult => ['shield', 'bg-info-soft text-info'],
                            \App\Enums\NotificationType::Warning, \App\Enums\NotificationType::Sanction, \App\Enums\NotificationType::ModerationAction => ['flag', 'bg-warning-soft text-warning'],
                            \App\Enums\NotificationType::TicketUpdated => ['help', 'bg-info-soft text-info'],
                            default => ['briefcase', 'bg-paper text-muted'],
                        };
                    @endphp
                    <li class="flex items-start gap-3 rounded-card border bg-surface px-4 py-3 sm:items-center {{ $notification->read_at ? 'border-line' : 'border-brand' }}">
                        <span class="grid size-10 shrink-0 place-items-center rounded-full {{ $warna }}"><x-icon :name="$ikon" /></span>
                        <div class="min-w-0 flex-1 sm:flex sm:items-center sm:justify-between sm:gap-4">
                            <div class="min-w-0">
                                <p class="wrap-anywhere text-base leading-6 {{ $notification->read_at ? '' : 'font-semibold' }}">{{ $notification->message }}</p>
                                <p class="text-sm text-muted">{{ $notification->created_at->diffForHumans() }}@if ($notification->read_at === null)<span class="ml-2 font-semibold text-brand">Baru</span>@endif</p>
                            </div>
                            @if ($url)
                                <a href="{{ $url }}" class="inline-flex min-h-11 shrink-0 items-center font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Lihat detail</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>
        @else
            <x-ui.empty-state title="Belum ada notifikasi." description="Kabar tentang lamaran, verifikasi, dan akun Anda akan tampil di sini." />
        @endif

        <x-ui.pagination :paginator="$notifications" />
    </main>

    <x-site-footer />
</body>
</html>
