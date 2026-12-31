<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ route('help.index') }}" class="inline-flex min-h-11 items-center gap-1 rounded-control pr-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="left" />Pusat Bantuan</a>
        <article class="rounded-card bg-surface p-5 shadow-soft sm:p-6">
            <x-ui.page-header :title="$ticket->subject">
                <x-ui.badge>{{ $ticket->status->label() }}</x-ui.badge>
            </x-ui.page-header>
            <p class="mt-4 text-sm text-muted">Dikirim {{ $ticket->created_at->diffForHumans() }}</p>
            <div class="mt-5 border-t border-line pt-5 text-base leading-7 text-ink">
                {!! nl2br(e($ticket->message)) !!}
            </div>
            @if ($ticket->admin_reply)
                <section class="mt-6 rounded-control bg-brand-soft p-4 sm:p-5">
                    <h2 class="text-lg font-semibold">Balasan Admin</h2>
                    <div class="mt-2 break-words text-base leading-7 text-ink">
                        {!! nl2br(e($ticket->admin_reply)) !!}
                    </div>
                </section>
                <p class="mt-4 text-sm text-muted">Jika masalah belum teratasi, silakan kirim tiket baru di Pusat Bantuan.</p>
            @endif
        </article>
    </main>

    <x-site-footer />
</body>
</html>
