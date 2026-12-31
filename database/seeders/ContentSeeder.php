<?php

namespace Database\Seeders;

use App\Enums\ContentType;
use App\Models\Content;
use Illuminate\Database\Seeder;

// Tanya jawab awal untuk Pusat Bantuan. Jalankan: php artisan db:seed --class=ContentSeeder
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $tanyaJawab = [
            'Apakah mencari kerja di KlikKerja berbayar?' => 'Tidak. Pencari kerja tidak dikenakan biaya apa pun. Kalau ada yang meminta uang agar Anda diterima, jangan dibayar dan laporkan lowongannya.',
            'Kenapa saya harus mengunggah KTP dan selfie?' => 'Supaya pencari dan pemberi kerja sama-sama jelas identitasnya. Fotonya hanya bisa dilihat Admin.',
            'Foto KTP saya ditolak. Harus bagaimana?' => 'Baca alasan penolakannya di halaman Verifikasi, lalu kirim foto baru. Pastikan tulisan di KTP terbaca, wajah terlihat jelas, dan ukuran tiap foto maksimal 4 MB.',
            'Kapan saya bisa menghubungi pemberi kerja?' => 'Setelah lamaran Anda diterima. Nomor WhatsApp dan alamat lengkapnya terbuka di halaman lamaran.',
            'Kenapa saya belum bisa memasang lowongan?' => 'Akun pemberi kerja harus terverifikasi dulu. Kirim foto KTP dan selfie, lalu tunggu diperiksa Admin.',
            'Bagaimana cara melaporkan lowongan yang mencurigakan?' => 'Masuk ke akun Anda, buka lowongannya, pilih Laporkan lowongan, lalu pilih alasannya. Admin akan memeriksanya.',
            'Bagaimana cara mengganti nomor WhatsApp?' => 'Buka Pengaturan, isi nomor baru, lalu simpan. Nomor bisa diganti setelah akun terverifikasi.',
            'Bagaimana cara menghapus akun?' => 'Buka Pengaturan, ketik HAPUS di bagian Hapus akun, lalu ajukan. Pengajuan bisa dibatalkan selama Admin belum menghapusnya.',
        ];

        $urutan = 0;
        foreach ($tanyaJawab as $pertanyaan => $jawaban) {
            // Yang sudah ada tidak ditimpa, supaya suntingan Admin tidak hilang saat seeder dijalankan ulang.
            Content::firstOrCreate(
                ['type' => ContentType::Faq->value, 'title' => $pertanyaan],
                ['body' => $jawaban, 'is_published' => true, 'sort_order' => ++$urutan],
            );
        }
    }
}
