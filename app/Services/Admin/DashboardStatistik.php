<?php

namespace App\Services\Admin;

use App\Enums\AdminTaskStatus;
use App\Enums\AdminTaskType;
use App\Enums\ApplicationStatus;
use App\Enums\ReportPriority;
use App\Models\AdminTask;
use App\Models\Application;
use App\Models\ApplicationStatusLog;
use App\Models\AuditLog;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Report;
use App\Models\SupportTicket;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

// Menyusun angka-angka untuk dashboard Admin. Dipisah dari controller supaya controller tetap "tipis"
// dan angkanya bisa diuji tanpa membuka halaman.
class DashboardStatistik
{
    // Pekerjaan yang menunggu lebih lama dari ini ditandai di dashboard.
    private const HARI_LAMA = 2;

    // Panjang grafik harian, termasuk hari ini.
    private const HARI_GRAFIK = 30;

    // Aksi di audit_logs yang layak tampil. Yang tidak ada di sini (mis. dokumen dilihat) sengaja dilewati.
    private const AKTIVITAS = [
        'verification.submitted' => 'Pengajuan verifikasi masuk',
        'verification.approved' => 'Verifikasi disetujui',
        'verification.rejected' => 'Verifikasi ditolak',
        'job_posting.hidden' => 'Lowongan disembunyikan',
        'job_posting.restored' => 'Lowongan ditampilkan kembali',
        'job_posting.unpublished' => 'Publikasi lowongan dihapus',
        'report.closed' => 'Laporan ditutup',
        'ticket.updated' => 'Tiket diperbarui',
        'user.warned' => 'Pengguna diberi peringatan',
        'user.suspended' => 'Akun ditangguhkan',
        'user.banned' => 'Akun diblokir',
        'user.restored' => 'Akun dipulihkan',
        'user.deleted' => 'Akun dihapus permanen',
    ];

    /**
     * Pekerjaan Admin yang belum selesai, yang terlama menunggu di atas. Ini "notifikasi"-nya Admin.
     *
     * @return array<int, array{ikon: string, judul: string, rincian: string, mendesak: bool, lama: bool, sejak: Carbon, tautan: string}>
     */
    public function perluDitangani(int $batas = 10): array
    {
        $hapusAkun = User::query()
            ->whereNotNull('deletion_requested_at')
            ->oldest('deletion_requested_at')
            ->limit($batas)
            ->get()
            ->map(fn (User $user) => [
                'ikon' => 'user',
                'judul' => 'Permintaan hapus akun',
                'rincian' => "Dari {$user->name}",
                'mendesak' => false,
                'sejak' => $user->deletion_requested_at,
                'tautan' => route('admin.users.show', $user),
            ]);

        return AdminTask::query()
            ->where('status', '!=', AdminTaskStatus::Done->value)
            ->oldest()
            ->oldest('id')
            ->limit($batas)
            ->get()
            ->map(fn (AdminTask $tugas) => $this->uraikan($tugas))
            ->filter() // objeknya sudah terhapus, mis. akun pengajunya
            ->toBase()
            ->concat($hapusAkun)
            ->sortBy('sejak')
            ->take($batas)
            ->map(fn (array $tugas) => [...$tugas, 'lama' => $tugas['sejak']->lt(now()->subDays(self::HARI_LAMA))])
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

    /**
     * Kejadian terakhir di KlikKerja, yang terbaru di atas.
     *
     * @return array<int, array{judul: string, rincian: ?string, waktu: Carbon}>
     */
    public function aktivitas(int $batas = 6): array
    {
        $catatan = AuditLog::query()
            ->with('subject')
            ->whereIn('action', array_keys(self::AKTIVITAS))
            ->latest()->latest('id')
            ->limit($batas)
            ->get()
            ->loadMorph('subject', [Verification::class => 'user'])
            ->toBase()
            ->map(fn (AuditLog $log) => [
                'judul' => self::AKTIVITAS[$log->action],
                'rincian' => match (true) { // null kalau objeknya sudah dihapus
                    $log->subject instanceof Verification => $log->subject->user->name,
                    $log->subject instanceof User => $log->subject->name,
                    $log->subject instanceof JobPosting => $log->subject->title,
                    $log->subject instanceof SupportTicket => $log->subject->subject,
                    default => null,
                },
                'waktu' => $log->created_at,
            ]);

        $pengguna = User::query()->latest()->limit($batas)->get()->toBase()->map(fn (User $user) => [
            'judul' => 'Pengguna baru mendaftar', 'rincian' => $user->name, 'waktu' => $user->created_at,
        ]);
        $lowongan = JobPosting::query()->latest()->limit($batas)->get()->toBase()->map(fn (JobPosting $job) => [
            'judul' => 'Lowongan baru dipasang', 'rincian' => $job->title, 'waktu' => $job->created_at,
        ]);
        $lamaran = Application::query()->with('job')->latest()->limit($batas)->get()->toBase()->map(fn (Application $lamaran) => [
            'judul' => 'Lamaran baru dikirim', 'rincian' => $lamaran->job->title, 'waktu' => $lamaran->created_at,
        ]);

        return $catatan->concat($pengguna)->concat($lowongan)->concat($lamaran)
            ->sortByDesc('waktu')
            ->take($batas)
            ->values()
            ->all();
    }

    /**
     * Angka ringkasan. "baru" = yang masuk dalam 7 hari terakhir.
     * Antrean verifikasi dan laporan tidak ada di sini: sudah tampil di "Perlu ditangani".
     *
     * @return array<int, array{judul: string, nilai: int, baru: int, keterangan: string, ikon: string, tautan: ?string}>
     */
    public function kartu(): array
    {
        $sejak = now()->subDays(7);
        $pencariKerja = User::query()->where('role', 'seeker')->count();
        $pemberiKerja = User::query()->where('role', 'employer')->count();
        $tanpaPeran = User::query()->whereNull('role')->count();
        $tanpaPelamar = JobPosting::query()->publiclyVisible()->doesntHave('applications')->count();
        $diterima = ApplicationStatusLog::query()->where('to_status', ApplicationStatus::Accepted->value);

        return [
            [
                'judul' => 'Pengguna',
                'ikon' => 'users',
                'nilai' => $pencariKerja + $pemberiKerja + $tanpaPeran,
                'baru' => User::query()->where('created_at', '>=', $sejak)->count(),
                'keterangan' => "{$pencariKerja} Pencari Kerja, {$pemberiKerja} Pemberi Kerja"
                    .($tanpaPeran > 0 ? ", {$tanpaPeran} belum memilih peran" : ''),
                'tautan' => route('admin.users.index'),
            ],
            [
                'judul' => 'Lowongan aktif',
                'ikon' => 'briefcase',
                'nilai' => JobPosting::query()->publiclyVisible()->count(),
                'baru' => JobPosting::query()->publiclyVisible()->where('created_at', '>=', $sejak)->count(),
                'keterangan' => $tanpaPelamar > 0 ? "{$tanpaPelamar} belum ada pelamar" : 'Tampil di halaman publik',
                'tautan' => route('admin.job-postings.index', ['tampilan' => 'tampil']),
            ],
            [
                'judul' => 'Lamaran',
                'ikon' => 'inbox',
                'nilai' => Application::query()->count(),
                'baru' => Application::query()->where('created_at', '>=', $sejak)->count(),
                'keterangan' => 'Semua lamaran yang pernah dikirim',
                'tautan' => null, // Admin memang tidak punya halaman daftar lamaran
            ],
            [
                'judul' => 'Lamaran diterima',
                'ikon' => 'check',
                'nilai' => Application::query()->where('status', ApplicationStatus::Accepted->value)->count(),
                'baru' => $diterima->clone()->where('created_at', '>=', $sejak)->count(),
                'keterangan' => 'Pelamar yang diterima Pemberi Kerja',
                'tautan' => null,
            ],
        ];
    }

    /**
     * Lowongan dan lamaran yang masuk per hari, dari yang terlama sampai hari ini.
     *
     * @return array<int, array{tanggal: string, label: string, lowongan: int, lamaran: int}>
     */
    public function harian(): array
    {
        $lowongan = $this->perHari(JobPosting::query());
        $lamaran = $this->perHari(Application::query());

        return array_map(fn (string $tanggal) => [
            'tanggal' => $tanggal,
            'label' => Carbon::parse($tanggal)->translatedFormat('j M'),
            'lowongan' => $lowongan[$tanggal],
            'lamaran' => $lamaran[$tanggal],
        ], array_keys($lowongan));
    }

    /**
     * Jumlah lowongan yang tampil di halaman publik per kategori, yang terbanyak di atas.
     *
     * @return array<int, array{nama: string, jumlah: int}>
     */
    public function kategori(): array
    {
        return Category::query()
            ->withCount(['jobPostings as jumlah' => fn (Builder $query) => $query->publiclyVisible()])
            ->orderByDesc('jumlah')
            ->orderBy('name')
            ->get()
            ->filter(fn (Category $kategori) => $kategori->jumlah > 0)
            ->toBase()
            ->map(fn (Category $kategori) => ['nama' => $kategori->name, 'jumlah' => (int) $kategori->jumlah])
            ->values()
            ->all();
    }

    /**
     * Jumlah baris per hari. Hari tanpa data tetap ada dengan nilai 0, supaya grafiknya tidak melompat.
     *
     * @return array<string, int> tanggal (Y-m-d) => jumlah
     */
    private function perHari(Builder $query): array
    {
        $awal = today()->subDays(self::HARI_GRAFIK - 1);
        $jumlah = $query->where('created_at', '>=', $awal)
            ->toBase()
            ->selectRaw('date(created_at) as tanggal, count(*) as jumlah')
            ->groupBy('tanggal')
            ->pluck('jumlah', 'tanggal');

        $hasil = [];
        for ($i = 0; $i < self::HARI_GRAFIK; $i++) {
            $tanggal = $awal->copy()->addDays($i)->toDateString();
            $hasil[$tanggal] = (int) ($jumlah[$tanggal] ?? 0);
        }

        return $hasil;
    }
}
