@extends('layouts.publik')

@section('judul', 'Cara Kerja')

@section('konten')
    <div class="mx-auto max-w-6xl space-y-8 px-4 py-10 sm:px-6 sm:py-12">
        <x-ui.page-header
            title="Cara kerja KlikKerja"
            description="Dua peran, satu alur yang sederhana. Komunikasi lanjutan dilakukan lewat WhatsApp setelah lamaran diterima."
        />

        <div class="grid gap-8 md:grid-cols-2 md:gap-12">
            <section class="overflow-hidden rounded-card bg-surface shadow-soft">
                <x-category-cover :category="new \App\Models\Category(['slug' => 'konstruksi'])" class="aspect-[5/2] w-full" />
                <div class="p-6 sm:p-8">
                <h2 class="text-3xl font-semibold text-ink">Untuk pencari kerja</h2>
                <ol class="mt-4 list-decimal space-y-4 pl-5 text-base leading-6 text-muted marker:font-bold marker:text-brand">
                    <li>Daftar dengan email atau akun Google, lalu pilih peran <strong class="text-ink">Pencari Kerja</strong>.</li>
                    <li>Lengkapi profil singkat dan pengalaman kerja.</li>
                    <li>Verifikasi nomor WhatsApp dengan kode OTP, lalu unggah foto KTP dan selfie memegang KTP.</li>
                    <li>Admin memeriksa dokumen. Anda diberi tahu hasilnya.</li>
                    <li>Setelah terverifikasi, cari lowongan dan kirim lamaran.</li>
                    <li>Jika lamaran diterima, nomor WhatsApp dan alamat kerja terbuka dan Anda bisa menghubungi pemberi kerja.</li>
                </ol>
                </div>
            </section>

            <section class="overflow-hidden rounded-card bg-surface shadow-soft">
                <x-category-cover :category="new \App\Models\Category(['slug' => 'perdagangan'])" class="aspect-[5/2] w-full" />
                <div class="p-6 sm:p-8">
                <h2 class="text-3xl font-semibold text-ink">Untuk pemberi kerja</h2>
                <ol class="mt-4 list-decimal space-y-4 pl-5 text-base leading-6 text-muted marker:font-bold marker:text-brand">
                    <li>Daftar dengan email atau akun Google, lalu pilih peran <strong class="text-ink">Pemberi Kerja</strong> (perorangan atau usaha).</li>
                    <li>Verifikasi nomor WhatsApp dan identitas penanggung jawab akun, sama seperti pencari kerja.</li>
                    <li>Setelah terverifikasi, pasang lowongan lengkap dengan upah dan jadwal.</li>
                    <li>Lihat pelamar, lalu terima atau tolak.</li>
                    <li>Jika diterima, kontak kedua pihak terbuka dan Anda bisa menghubungi pelamar lewat WhatsApp.</li>
                </ol>
                </div>
            </section>
        </div>

        <x-ui.alert variant="warning" title="Tetap waspada">
            <ul class="list-disc space-y-2 pl-5">
                <li>Jangan membayar biaya apa pun untuk mendapatkan pekerjaan. Pencari kerja tidak dikenakan biaya di KlikKerja.</li>
                <li>Beri tahu keluarga atau orang tepercaya mengenai lokasi dan jadwal kerja Anda.</li>
                <li>Laporkan lowongan atau profil yang mencurigakan.</li>
                <li>Lowongan yang melibatkan pekerja anak, eksploitasi, atau pekerjaan berbahaya tanpa perlindungan dilarang.</li>
            </ul>
        </x-ui.alert>

        <div class="flex flex-col gap-3 border-t border-line pt-6 sm:flex-row sm:items-center sm:justify-between">
            <p class="max-w-prose text-base leading-6 text-muted">Siapa pun bisa melihat lowongan. Untuk melamar, akun Anda harus terverifikasi dulu.</p>
            <x-ui.button href="{{ route('job-postings.public.index') }}" variant="secondary">Lihat lowongan</x-ui.button>
        </div>
    </div>
@endsection
