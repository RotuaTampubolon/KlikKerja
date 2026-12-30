<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pilih Peran - KlikKerja</title>
    <x-head-assets />
</head>
<body class="min-h-screen bg-paper px-4 py-6 font-sans text-ink antialiased sm:px-6 sm:py-10">
    <main class="mx-auto max-w-3xl">
        <a href="{{ route('beranda') }}" class="inline-flex min-h-11 items-center text-lg font-semibold tracking-tight text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand"><x-logo /></a>

        <section class="mt-5 rounded-card bg-surface p-5 shadow-soft sm:p-8">
            <header class="max-w-prose">
                <p class="text-sm font-semibold text-brand">Satu langkah lagi</p>
                <h1 class="mt-2 text-4xl font-semibold tracking-tight">Pilih peran Anda</h1>
                <p class="mt-2 text-base leading-6 text-muted">
                    Peran hanya dapat dipilih satu kali dan tidak bisa diubah, jadi pilih yang paling sesuai.
                </p>
            </header>

            <form method="POST" action="{{ route('role.store') }}" class="mt-8 grid gap-6">
                @csrf

                <fieldset>
                    <legend class="mb-3 text-base font-semibold">Saya ingin bergabung sebagai</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer flex-wrap items-start gap-3 overflow-hidden rounded-card border-2 border-line p-4 transition-colors hover:border-brand hover:bg-brand-soft has-[:checked]:border-brand has-[:checked]:bg-brand-soft has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-brand">
                            <x-category-cover :category="new \App\Models\Category(['slug' => 'konstruksi'])" class="aspect-video w-full rounded-control" />
                            <input type="radio" name="role" value="seeker" class="mt-1 h-5 w-5 shrink-0 accent-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand" @checked(old('role') === 'seeker')>
                            <span class="flex-1">
                                <span class="block text-lg font-semibold">Pencari Kerja</span>
                                <span class="mt-1 block text-base leading-6 text-muted">Saya ingin mencari lowongan dan melamar pekerjaan.</span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer flex-wrap items-start gap-3 overflow-hidden rounded-card border-2 border-line p-4 transition-colors hover:border-brand hover:bg-brand-soft has-[:checked]:border-brand has-[:checked]:bg-brand-soft has-[:focus-visible]:outline-2 has-[:focus-visible]:outline-offset-2 has-[:focus-visible]:outline-brand">
                            <x-category-cover :category="new \App\Models\Category(['slug' => 'perdagangan'])" class="aspect-video w-full rounded-control" />
                            <input type="radio" name="role" value="employer" class="mt-1 h-5 w-5 shrink-0 accent-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand" @checked(old('role') === 'employer')>
                            <span class="flex-1">
                                <span class="block text-lg font-semibold">Pemberi Kerja</span>
                                <span class="mt-1 block text-base leading-6 text-muted">Saya membutuhkan tenaga kerja untuk usaha atau rumah tangga.</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                @error('role')
                    <x-ui.alert variant="danger">{{ $message }}</x-ui.alert>
                @enderror

                <label class="flex min-h-11 cursor-pointer items-start gap-3 text-base leading-6 text-muted">
                    <input type="checkbox" name="consent" value="1" class="mt-1 h-5 w-5 shrink-0 accent-brand focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand" @checked(old('consent'))>
                    <span>
                        Saya menyetujui
                        <a href="{{ route('syarat') }}" target="_blank" rel="noopener" class="font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Syarat dan Ketentuan</a>
                        serta
                        <a href="{{ route('privasi') }}" target="_blank" rel="noopener" class="font-medium text-brand underline underline-offset-2 hover:text-brand-strong focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Kebijakan Privasi</a>.
                    </span>
                </label>

                @error('consent')
                    <x-ui.alert variant="danger">{{ $message }}</x-ui.alert>
                @enderror

                <x-ui.button type="submit" class="w-full sm:w-auto">Lanjutkan</x-ui.button>
            </form>
        </section>

        <form method="POST" action="{{ route('logout') }}" class="mt-4">
            @csrf
            <button type="submit" class="min-h-11 rounded-control px-3 text-sm font-medium text-muted underline underline-offset-2 hover:text-ink focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand">Keluar</button>
        </form>
    </main>
</body>
</html>
