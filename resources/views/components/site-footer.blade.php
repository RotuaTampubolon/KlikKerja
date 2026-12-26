<footer {{ $attributes->class('mt-auto bg-brand-strong text-surface') }}>
    <div class="mx-auto grid max-w-6xl gap-8 px-4 py-12 sm:px-6 md:grid-cols-[1.4fr_1fr_1fr]">
        <div>
            <x-logo />
            <p class="mt-4 max-w-[34ch] text-base leading-6">Pencari kerja tidak dikenakan biaya apa pun. Laporkan lowongan yang meminta uang.</p>
        </div>
        @foreach ([
            'Pekerjaan' => ['job-postings.public.index' => 'Lowongan', 'cara-kerja' => 'Cara Kerja', 'help.index' => 'Bantuan'],
            'Ketentuan' => ['syarat' => 'Syarat & Ketentuan', 'privasi' => 'Kebijakan Privasi'],
        ] as $judul => $tautan)
            <nav aria-label="{{ $judul }}">
                <p class="font-display text-xl font-semibold">{{ $judul }}</p>
                <ul class="mt-2">
                    @foreach ($tautan as $route => $label)
                        <li><a href="{{ route($route) }}" class="inline-flex min-h-11 items-center text-base hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-surface">{{ $label }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>
    <div class="mx-auto max-w-6xl px-4 sm:px-6"><p class="border-t border-surface/20 py-5 text-sm">&copy; {{ date('Y') }} KlikKerja</p></div>
</footer>
