{{-- Penjelasan cara kerja platform, mengikuti alur pengguna di PRD (bagian 8). --}}
@extends('layouts.publik')

@section('judul', 'Cara Kerja')

@section('konten')
    <section class="mx-auto max-w-5xl px-4 py-12">
        <h1 class="text-2xl font-bold">Cara kerja KlikKerja</h1>
        <p class="mt-2 text-gray-600">Dua peran, satu alur yang sederhana. Komunikasi lanjutan dilakukan lewat WhatsApp setelah lamaran diterima.</p>

        {{-- md:grid-cols-2 = dua kolom di layar sedang ke atas, satu kolom di HP --}}
        <div class="mt-8 grid gap-8 md:grid-cols-2">
            <div class="rounded-xl bg-white p-6 shadow">
                <h2 class="text-lg font-semibold">Untuk pencari kerja</h2>
                {{-- ol = daftar bernomor: urutan langkah penting --}}
                <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm text-gray-700">
                    <li>Masuk dengan akun Google, lalu pilih peran <strong>Pencari Kerja</strong>.</li>
                    <li>Lengkapi profil singkat dan pengalaman kerja.</li>
                    <li>Verifikasi nomor WhatsApp dengan kode OTP, lalu unggah foto KTP dan selfie memegang KTP.</li>
                    <li>Admin memeriksa dokumen. Anda diberi tahu hasilnya.</li>
                    <li>Setelah terverifikasi, cari lowongan dan kirim lamaran.</li>
                    <li>Jika lamaran diterima, nomor WhatsApp dan alamat kerja terbuka dan Anda bisa menghubungi pemberi kerja.</li>
                </ol>
            </div>

            <div class="rounded-xl bg-white p-6 shadow">
                <h2 class="text-lg font-semibold">Untuk pemberi kerja</h2>
                <ol class="mt-4 list-decimal space-y-2 pl-5 text-sm text-gray-700">
                    <li>Masuk dengan akun Google, lalu pilih peran <strong>Pemberi Kerja</strong> (perorangan atau usaha).</li>
                    <li>Verifikasi nomor WhatsApp dan identitas penanggung jawab akun, sama seperti pencari kerja.</li>
                    <li>Setelah terverifikasi, pasang lowongan lengkap dengan upah dan jadwal.</li>
                    <li>Lihat pelamar, lalu terima atau tolak.</li>
                    <li>Jika diterima, kontak kedua pihak terbuka dan Anda bisa menghubungi pelamar lewat WhatsApp.</li>
                </ol>
            </div>
        </div>

        {{-- Edukasi keselamatan (PRD 7.5): wajib ditampilkan kepada pengguna --}}
        <div class="mt-8 rounded-xl border border-amber-200 bg-amber-50 p-6">
            <h2 class="text-lg font-semibold text-amber-900">Tetap waspada</h2>
            <ul class="mt-3 list-disc space-y-2 pl-5 text-sm text-amber-900">
                <li>Jangan membayar biaya apa pun untuk mendapatkan pekerjaan. Pencari kerja tidak dikenakan biaya di KlikKerja.</li>
                <li>Beri tahu keluarga atau orang tepercaya mengenai lokasi dan jadwal kerja Anda.</li>
                <li>Laporkan lowongan atau profil yang mencurigakan.</li>
                <li>Lowongan yang melibatkan pekerja anak, eksploitasi, atau pekerjaan berbahaya tanpa perlindungan dilarang.</li>
            </ul>
        </div>

        <p class="mt-8 text-sm text-gray-500">
            Pencarian lowongan hanya tersedia setelah Anda masuk dan akun Anda terverifikasi.
        </p>
    </section>
@endsection