<?php

namespace App\Services\Admin;

use App\Enums\AdminTaskStatus;
use App\Enums\AdminTaskType;
use App\Enums\ReportPriority;
use App\Enums\VerificationStatus;
use App\Models\AdminTask;
use App\Models\Application;
use App\Models\JobPosting;
use App\Models\Report;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Support\Carbon;

// Menyusun angka-angka untuk dashboard Admin. Dipisah dari controller supaya controller tetap "tipis"
// dan angkanya bisa diuji tanpa membuka halaman.
class DashboardStatistik
{
    /**
     * Pekerjaan Admin yang belum selesai, yang terlama menunggu di atas. Ini "notifikasi"-nya Admin.
     *
     * @return array<int, array{ikon: string, judul: string, rincian: string, mendesak: bool, sejak: Carbon, tautan: string}>
     */
    public function perluDitangani(int $batas = 10): array
    {
        return AdminTask::query()
            ->where('status', '!=', AdminTaskStatus::Done->value)
            ->oldest()
            ->oldest('id')
            ->limit($batas)
            ->get()
            ->map(fn (AdminTask $tugas) => $this->uraikan($tugas))
            ->filter() // objeknya sudah terhapus, mis. akun pengajunya
            ->values()
            ->all();
    }

    private function uraikan(AdminTask $tugas): ?array
    {
        $objek = match ($tugas->type) {
            AdminTaskType::Verification => Verification::with('user')->find($tugas->ref_id),
            AdminTaskType::Report => Report::with(['user', 'reportable'])->find($tugas->ref_id),
            AdminTaskType::Ticket => SupportTicket::with('user')->find($tugas->ref_id),
        };

        if ($objek === null) {
            return null;
        }

        [$ikon, $judul, $rincian, $tautan] = match ($tugas->type) {
            AdminTaskType::Verification => [
                'shield', 'Verifikasi identitas', "Diajukan {$objek->user->name}", route('admin.verifikasi.show', $objek),
            ],
            AdminTaskType::Report => [
                'flag',
                "Laporan: {$objek->reason->label()}",
                ($objek->reportable?->title ?? 'Lowongan dihapus').", dilaporkan {$objek->user->name}",
                route('admin.reports.show', $objek),
            ],
            AdminTaskType::Ticket => [
                'ticket', "Tiket: {$objek->subject}", "Dari {$objek->user->name}", route('admin.tickets.show', $objek),
            ],
        };

        return [
            'ikon' => $ikon,
            'judul' => $judul,
            'rincian' => $rincian,
            'mendesak' => $tugas->type === AdminTaskType::Report && $objek->priority === ReportPriority::High,
            'sejak' => $tugas->created_at,
            'tautan' => $tautan,
        ];
    }

    // Mengembalikan daftar "kartu" untuk ditampilkan. Setiap kartu:
    //   judul      : nama metrik
    //   nilai      : angka, atau NULL jika datanya belum tersedia (modul pemiliknya belum ada)
    //   keterangan : penjelasan singkat di bawah angka
    //   tautan     : alamat tujuan jika ada halaman rinciannya, atau NULL
    public function kartu(): array
    {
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
                'tautan' => route('admin.users.index'),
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
                'tautan' => route('admin.reports.index'),
            ],

            [
                'judul' => 'Lowongan aktif',
                'nilai' => JobPosting::query()->publiclyVisible()->count(),
                'keterangan' => 'Tampil di halaman publik',
                'tautan' => route('admin.job-postings.index', ['tampilan' => 'tampil']),
            ],
            [
                'judul' => 'Lamaran',
                'nilai' => Application::query()->count(),
                'keterangan' => 'Seluruh lamaran yang pernah dikirim',
                'tautan' => null, // Admin memang tidak punya halaman daftar lamaran
            ],
            [
                // Satu lowongan dengan tiga laporan tetap dihitung satu.
                'judul' => 'Lowongan perlu ditinjau',
                'nilai' => Report::query()->open()
                    ->where('reportable_type', (new JobPosting)->getMorphClass())
                    ->distinct()
                    ->count('reportable_id'),
                'keterangan' => 'Lowongan dengan laporan terbuka',
                'tautan' => route('admin.job-postings.index', ['tampilan' => 'dilaporkan']),
            ],
        ];
    }
}