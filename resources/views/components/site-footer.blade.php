<footer class="mt-auto border-t border-line bg-surface">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-8 gap-y-3 px-4 py-6 text-sm text-muted sm:px-6">
        <p>&copy; {{ date('Y') }} KlikKerja. Pencari kerja tidak dikenakan biaya apa pun.</p>
        <nav class="flex flex-wrap gap-x-5" aria-label="Tautan kaki halaman">
            @foreach (['cara-kerja' => 'Cara Kerja', 'help.index' => 'Bantuan', 'syarat' => 'Syarat & Ketentuan', 'privasi' => 'Kebijakan Privasi'] as $route => $label)
                <a href="{{ route($route) }}" class="flex min-h-11 items-center hover:text-ink hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</footer>
