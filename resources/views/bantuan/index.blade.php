<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pusat Bantuan - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-5xl space-y-6 px-4 py-8 sm:px-6 sm:py-10">
        <x-ui.page-header title="Pusat Bantuan" />

        @if (session('status'))
            <x-ui.alert variant="success">{{ session('status') }}</x-ui.alert>
        @endif

        @foreach (['faq' => 'Pertanyaan umum', 'help_page' => 'Panduan'] as $jenis => $judul)
            @if ($contents->has($jenis))
                <section>
                    <h2 class="text-xl font-semibold">{{ $judul }}</h2>
                    <div class="mt-3 divide-y divide-line border-y border-line">
                        @foreach ($contents[$jenis] as $content)
                            <details class="py-2">
                                <summary class="min-h-11 cursor-pointer content-center text-base font-medium focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $content->title }}</summary>
                                <p class="max-w-prose whitespace-pre-line pb-3 text-base leading-6 text-muted">{{ $content->body }}</p>
                            </details>
                        @endforeach
                    </div>
                </section>
            @endif
        @endforeach

        @auth
            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_minmax(16rem,0.8fr)]">
                <section>
                    <h2 class="text-xl font-semibold">Kirim tiket bantuan</h2>
                    <form method="POST" action="{{ route('support-tickets.store') }}" class="mt-4 grid gap-4">
                        @csrf
                        <x-ui.input
                            id="subject"
                            name="subject"
                            type="text"
                            label="Subjek"
                            :value="old('subject')"
                            required
                        />
                        <x-ui.textarea
                            id="message"
                            name="message"
                            label="Pesan"
                            :value="old('message')"
                            rows="6"
                            required
                        />
                        <x-ui.button type="submit" class="w-full sm:w-fit">Kirim tiket</x-ui.button>
                    </form>
                </section>

                <section class="border-t border-line pt-6 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0">
                    <h2 class="text-xl font-semibold">Tiket saya</h2>
                    <ul class="mt-3 divide-y divide-line border-y border-line">
                        @forelse ($tickets as $ticket)
                            <li class="flex flex-col gap-2 py-3">
                                <a href="{{ route('support-tickets.show', $ticket) }}" class="min-h-11 content-center text-base font-medium text-brand underline-offset-2 hover:text-brand-strong hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $ticket->subject }}</a>
                                <x-ui.badge>{{ $ticket->status->label() }}</x-ui.badge>
                            </li>
                        @empty
                            <li class="py-4 text-base text-muted">Belum ada tiket.</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        @else
            <x-ui.card>
                <p class="text-base leading-6 text-muted">
                    <a href="{{ route('login') }}" class="font-semibold text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Masuk</a>
                    untuk mengirim tiket bantuan.
                </p>
            </x-ui.card>
        @endauth
    </main>

    <x-site-footer />
</body>
</html>
