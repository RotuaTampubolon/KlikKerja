<?php

namespace App\Services\Admin;

use App\Enums\AdminTaskStatus;
use App\Enums\AdminTaskType;
use App\Enums\VerificationStatus;
use App\Models\AdminTask;
use App\Models\User;
use App\Models\Verification;

// Menyusun angka-angka untuk dashboard Admin. Dipisah dari controller supaya controller tetap "tipis"
// dan angkanya bisa diuji tanpa membuka halaman.
class DashboardStatistik
{
    // Mengembalikan daftar "kartu" untuk ditampilkan. Setiap kartu:
    //   judul      : nama metrik
    //   nilai      : angka, atau NULL jika datanya belum tersedia (modul pemiliknya belum ada)
    //   keterangan : penjelasan singkat di bawah angka
    //   tautan     : alamat tujuan jika ada halaman rinciannya, atau NULL
    public function kartu(): array
    {
        // ---------- Data yang SUDAH ada di modul kita ----------
        $totalPengguna = User::query()->count();
        $pencariKerja = User::query()->where('role', 'seeker')->count();
        $pemberiKerja = User::query()->where('role', 'employer')->count();

        // Pengajuan verifikasi yang masih menunggu pemeriksaan.
        $verifikasiMenunggu = Verification::query()
            ->where('status', VerificationStatus::Pending->value)
            ->count();

        // "Laporan masuk" dihitung dari antrean Admin: pekerjaan berjenis report yang belum Selesai.
        // Anggota 3 memasukkan laporan lewat AdminTaskQueue::push(), jadi angka ini otomatis hidup
        // begitu modul laporan mereka selesai, tanpa perlu mengubah kode di sini.
        $laporanMasuk = AdminTask::query()
            ->where('type', AdminTaskType::Report->value)
            ->where('status', '!=', AdminTaskStatus::Done->value)
            ->count();

        return [
            [
                'judul' => 'Pengguna',
                'nilai' => $totalPengguna,
                'keterangan' => "{$pencariKerja} Pencari Kerja, {$pemberiKerja} Pemberi Kerja",
                'tautan' => null, // halaman manajemen pengguna belum ada
            ],
            [
                'judul' => 'Antrean verifikasi',
                'nilai' => $verifikasiMenunggu,
                'keterangan' => 'Pengajuan menunggu pemeriksaan',
                'tautan' => route('admin.verifikasi.index'),
            ],
            [
                'judul' => 'Laporan masuk',
                'nilai' => $laporanMasuk,
                'keterangan' => 'Laporan yang belum ditangani',
                'tautan' => null, // halaman moderasi milik Anggota 3
            ],

            // ---------- Data milik modul LAIN yang tabelnya belum ada ----------
            // NULL berarti "belum tersedia", bukan nol. Menampilkan 0 akan menyesatkan: seolah-olah
            // sudah dihitung dan memang kosong. Saat modulnya selesai, isi nilai dari model mereka.
            [
                'judul' => 'Lowongan aktif',
                'nilai' => null, // menunggu modul Lowongan (Anggota 3)
                'keterangan' => 'Menunggu modul Lowongan',
                'tautan' => null,
            ],
            [
                'judul' => 'Lamaran',
                'nilai' => null, // menunggu modul Lamaran (Anggota 4)
                'keterangan' => 'Menunggu modul Lamaran',
                'tautan' => null,
            ],
            [
                'judul' => 'Lowongan perlu ditinjau',
                'nilai' => null, // menunggu modul Moderasi (Anggota 3)
                'keterangan' => 'Menunggu modul Moderasi',
                'tautan' => null,
            ],
        ];
    }
}