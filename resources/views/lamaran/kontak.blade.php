{{-- Kontak pihak lain. Hanya dibuka lewat ContactController setelah lamaran diterima dan akses diperiksa. --}}
@php
    $namaKontak = $viewer === 'seeker'
        ? ($contact->employerProfile?->display_name ?? $contact->name)
        : $contact->name;
    $pesan = $viewer === 'seeker'
        ? 'Halo, saya pelamar "'.$application->job->title.'" di KlikKerja.'
        : 'Halo, lamaran Anda untuk "'.$application->job->title.'" di KlikKerja diterima.';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kontak - KlikKerja</title>
    <x-head-assets />
</head>
<body class="flex min-h-screen flex-col bg-paper font-sans text-ink antialiased">
    <x-user-nav />

    <main class="w-full mx-auto max-w-3xl space-y-5 px-4 py-8 sm:px-6 sm:py-10">
        <a href="{{ $viewer === 'seeker' ? route('applications.show', $application) : route('applicants.index', $application->job) }}" class="inline-flex min-h-11 items-center gap-1 rounded-control pr-2 text-base font-semibold text-brand hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-icon name="left" />{{ $viewer === 'seeker' ? 'Detail lamaran' : 'Daftar Pelamar' }}</a>

        @if ($viewer === 'seeker' && ($application->job->is_hidden || $contact->currentRestriction()))
            <x-ui.alert variant="danger" :title="$application->job->is_hidden ? 'Lowongan ini diturunkan Admin' : 'Akun pemberi kerja dibatasi Admin'">
                Berhati-hatilah sebelum datang atau menghubungi pemberi kerja, dan jangan membayar apa pun. <a href="{{ route('help.index') }}" class="font-semibold underline underline-offset-2">Tanya lewat Pusat Bantuan</a> kalau ragu.
            </x-ui.alert>
        @endif

        @if ($viewer === 'seeker')
            <x-ui.alert variant="warning" title="Sebelum menghubungi">
                <ul class="list-disc space-y-1 pl-5">
                    <li>Jangan pernah membayar biaya apa pun untuk mendapatkan pekerjaan.</li>
                    <li>Beri tahu keluarga atau orang tepercaya lokasi dan jam kerja Anda.</li>
                    <li>Jangan membagikan kode OTP, kata sandi, atau foto KTP lewat chat.</li>
                </ul>
            </x-ui.alert>
        @endif

        <article class="rounded-card bg-surface p-5 shadow-soft sm:p-6">
            <p class="text-sm font-semibold text-brand">{{ $viewer === 'seeker' ? 'Kontak Pemberi Kerja' : 'Kontak Pencari Kerja' }}</p>
            <h1 class="mt-1 text-2xl font-semibold leading-tight tracking-tight">{{ $namaKontak }}</h1>
            <p class="mt-1 text-base text-muted">{{ $application->job->title }}</p>

            <dl class="mt-5 divide-y divide-line border-t border-line">
                <div class="py-3">
                    <dt class="text-sm text-muted">Nomor WhatsApp</dt>
                    <dd class="mt-1 text-base font-medium">{{ $contact->whatsapp_number ? '+'.$contact->whatsapp_number : 'Belum tersedia' }}</dd>
                </div>
                <div class="py-3">
                    <dt class="text-sm text-muted">Jadwal kerja</dt>
                    <dd class="mt-1 text-base font-medium">{{ $application->job->workDateLabel() }}, {{ $application->job->workTimeLabel() }}</dd>
                </div>
                @if ($viewer === 'seeker')
                    <div class="py-3">
                        <dt class="text-sm text-muted">Alamat kerja</dt>
                        <dd class="mt-1 whitespace-pre-line text-base font-medium">{{ $application->job->location_detail }}</dd>
                        <dd class="mt-1 text-base text-muted">{{ $application->job->region?->label() }}</dd>
                    </div>
                @endif
            </dl>

            @if ($contact->whatsapp_number)
                <x-ui.button href="https://wa.me/{{ $contact->whatsapp_number }}?text={{ rawurlencode($pesan) }}" target="_blank" rel="noopener noreferrer" class="mt-5 w-full sm:w-fit">Hubungi via WhatsApp</x-ui.button>
            @endif
        </article>
    </main>

    <x-site-footer />
</body>
</html>
