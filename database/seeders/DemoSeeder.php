<?php

namespace Database\Seeders;

use App\Enums\AccountType;
use App\Enums\AdminTaskType;
use App\Enums\ApplicationStatus;
use App\Enums\ReportPriority;
use App\Enums\ReportReason;
use App\Enums\ReportStatus;
use App\Enums\Role;
use App\Enums\VerificationStatus;
use App\Models\Application;
use App\Models\Category;
use App\Models\JobPosting;
use App\Models\Region;
use App\Models\SupportTicket;
use App\Models\User;
use App\Services\AdminTaskQueue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use RuntimeException;

// Akun, lowongan, lamaran, laporan, dan tiket contoh untuk demo. Semua orangnya karangan. Tidak ikut DatabaseSeeder; jalankan:
//   php artisan db:seed --class=DemoSeeder
// Aman dijalankan ulang: tanggal kerja dimajukan lagi, isi yang sudah disunting tidak ditimpa.
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $sandi = $this->sandi();

        DB::transaction(function () use ($sandi) {
            $pemberi = $this->pemberi($sandi);
            $pencari = $this->pencari($sandi);
            $lowongan = $this->isiLowongan($pemberi);
            $this->isiLamaran($pencari, $lowongan);
            $this->isiAntreanAdmin($pencari, $pemberi, $lowongan);
        });
    }

    // Kata sandi bawaan terbaca di repo, jadi hanya untuk komputer sendiri. Di hosting wajib dari .env.
    private function sandi(): string
    {
        if (app()->environment(['local', 'testing'])) {
            return 'password';
        }

        $sandi = (string) config('klikkerja.demo_password');
        if (mb_strlen($sandi) < 8) {
            throw new RuntimeException('Isi DEMO_PASSWORD di .env dulu, minimal 8 karakter.');
        }

        return $sandi;
    }

    private function pemberi(string $sandi): User
    {
        $user = $this->akun('pemberi@klikkerja.test', 'Sari Pemberi', Role::Employer, '6281200000002', $sandi);
        $user->employerProfile()->firstOrCreate([], [
            'account_type' => AccountType::Individual,
            'display_name' => 'Sari Pemberi',
            'region_id' => $this->wilayah('medan'),
            'additional_info' => 'Sering butuh tenaga harian untuk rumah, kebun, dan usaha kecil.',
        ]);

        return $user;
    }

    private function pencari(string $sandi): User
    {
        $user = $this->akun('pencari@klikkerja.test', 'Budi Pencari', Role::Seeker, '6281200000001', $sandi);
        $profil = $user->seekerProfile()->firstOrCreate([], ['summary' => 'Terbiasa membersihkan rumah dan merawat taman.']);

        if ($profil->workExperiences()->doesntExist()) {
            $profil->workExperiences()->create([
                'title' => 'Tukang kebun',
                'workplace' => 'Perumahan di Medan',
                'started_at' => '2024-03-01',
                'ended_at' => '2025-12-31',
                'description' => 'Merawat taman beberapa rumah setiap minggu.',
            ]);
        }

        return $user;
    }

    /** @return array<string, JobPosting> */
    private function isiLowongan(User $pemberi): array
    {
        // [slug, judul, kategori, wilayah, uraian, orang, jenis, mulai, selesai, upah, satuan]
        $data = [
            ['demo-tukang-kebun', 'Tukang Kebun Harian', 'kebersihan', 'medan', 'Memotong rumput dan merapikan taman rumah.', 1, 'harian', '08:00', '16:00', 120000, 'per_hari'],
            ['demo-penjaga-warung', 'Penjaga Warung Kelontong', 'perdagangan', 'medan', 'Melayani pembeli, menata barang, dan mencatat penjualan.', 1, 'penuh_waktu', '07:00', '15:00', 1800000, 'per_bulan'],
            ['demo-tukang-cat', 'Tukang Cat Rumah', 'konstruksi', 'binjai', 'Mengecat ulang dinding luar rumah satu lantai. Cat dan alat disediakan.', 2, 'kontrak', '08:00', '17:00', 1500000, 'per_pekerjaan'],
            ['demo-bantu-masak', 'Bantu Masak Katering', 'kuliner', 'medan', 'Menyiapkan bahan dan mengemas nasi kotak untuk acara.', 3, 'harian', '05:00', '11:00', 100000, 'per_hari'],
            ['demo-panen-jagung', 'Pekerja Panen Jagung', 'pertanian', 'karo', 'Memanen dan mengangkut jagung ke tepi jalan.', 6, 'harian', '07:00', '15:00', 110000, 'per_hari'],
            ['demo-kurir', 'Pengantar Galon dan Gas', 'transportasi', 'deli-serdang', 'Mengantar galon dan gas ke pelanggan sekitar. Kendaraan disediakan.', 1, 'paruh_waktu', '09:00', '14:00', 15000, 'per_jam'],
            ['demo-art', 'Asisten Rumah Tangga Pulang Hari', 'jasa-rumah-tangga', 'medan', 'Mencuci, menyetrika, dan membersihkan rumah.', 1, 'paruh_waktu', '08:00', '13:00', 1200000, 'per_bulan'],
            ['demo-angkut', 'Bantu Angkut Pindahan', 'lainnya', 'pematangsiantar', 'Mengangkat perabot dari rumah lama ke truk, lalu ke rumah baru.', 4, 'harian', '08:00', '14:00', 130000, 'per_hari'],
            ['demo-pembersih-penginapan', 'Pembersih Penginapan', 'kebersihan', 'samosir', 'Membersihkan kamar, mengganti seprai, dan menyapu halaman penginapan.', 2, 'penuh_waktu', '07:00', '15:00', 2000000, 'per_bulan'],
            ['demo-kebersihan-acara', 'Petugas Kebersihan Acara', 'kebersihan', 'toba', 'Menjaga kebersihan lokasi acara dan mengumpulkan sampah setelah selesai.', 5, 'harian', '09:00', '18:00', 125000, 'per_hari'],
            ['demo-tukang-bangunan', 'Tukang Bangunan', 'konstruksi', 'tapanuli-utara', 'Memasang bata dan mengaduk semen untuk rumah satu lantai.', 3, 'harian', '08:00', '17:00', 170000, 'per_hari'],
            ['demo-pasang-keramik', 'Tukang Pasang Keramik', 'konstruksi', 'toba', 'Memasang keramik lantai rumah, luas sekitar 40 meter persegi.', 1, 'kontrak', '08:00', '16:00', 2000000, 'per_pekerjaan'],
            ['demo-pemetik-kopi', 'Pemetik Kopi', 'pertanian', 'humbang-hasundutan', 'Memetik buah kopi yang sudah merah dan membawanya ke tempat penimbangan.', 8, 'harian', '07:00', '14:00', 100000, 'per_hari'],
            ['demo-tanam-bawang', 'Penanam Bawang Merah', 'pertanian', 'samosir', 'Menyiapkan bedengan dan menanam bibit bawang merah.', 4, 'harian', '07:00', '15:00', 110000, 'per_hari'],
            ['demo-pelayan-rumah-makan', 'Pelayan Rumah Makan', 'kuliner', 'toba', 'Mencatat pesanan, mengantar makanan, dan membersihkan meja.', 2, 'paruh_waktu', '16:00', '21:00', 75000, 'per_hari'],
            ['demo-kue-kering', 'Pembuat Kue Kering', 'kuliner', 'pematangsiantar', 'Mencetak, memanggang, dan mengemas kue kering pesanan.', 3, 'harian', '08:00', '15:00', 105000, 'per_hari'],
            ['demo-sopir-barang', 'Sopir Antar Barang', 'transportasi', 'asahan', 'Mengantar bahan bangunan ke pelanggan dengan mobil bak terbuka milik toko.', 1, 'penuh_waktu', '08:00', '16:00', 2500000, 'per_bulan'],
            ['demo-kurir-paket', 'Kurir Paket', 'transportasi', 'medan', 'Mengantar paket ke rumah pelanggan dan mencatat penerimanya.', 4, 'harian', '08:00', '17:00', 140000, 'per_hari'],
            ['demo-setrika-laundry', 'Penyetrika Laundry', 'jasa-rumah-tangga', 'medan', 'Menyetrika, melipat, dan mengemas pakaian pelanggan.', 2, 'paruh_waktu', '09:00', '14:00', 12000, 'per_jam'],
            ['demo-pengasuh-anak', 'Pengasuh Anak Siang Hari', 'jasa-rumah-tangga', 'deli-serdang', 'Menemani dua anak usia sekolah dan menyiapkan makan siang.', 1, 'penuh_waktu', '07:00', '16:00', 1700000, 'per_bulan'],
            ['demo-toko-oleh-oleh', 'Penjaga Toko Oleh-oleh', 'perdagangan', 'samosir', 'Melayani pembeli, menata barang, dan menerima pembayaran.', 2, 'penuh_waktu', '09:00', '17:00', 1900000, 'per_bulan'],
            ['demo-toko-pakaian', 'Pramuniaga Toko Pakaian', 'perdagangan', 'binjai', 'Membantu pembeli mencari ukuran dan merapikan pakaian di rak.', 2, 'paruh_waktu', '14:00', '20:00', 80000, 'per_hari'],
            ['demo-parkir-acara', 'Pengatur Parkir Acara', 'lainnya', 'toba', 'Mengarahkan kendaraan pengunjung dan menjaga jalur masuk tetap lancar.', 6, 'harian', '08:00', '17:00', 120000, 'per_hari'],
            ['demo-sortir-sayur', 'Penyortir Sayur', 'lainnya', 'karo', 'Memilah sayur menurut ukuran, lalu menimbang dan mengemasnya.', 5, 'harian', '06:00', '12:00', 95000, 'per_hari'],
        ];

        $hasil = [];
        foreach ($data as $i => [$slug, $judul, $kategori, $wilayah, $uraian, $orang, $jenis, $mulai, $selesai, $upah, $satuan]) {
            $tanggal = now()->addDays(7 + $i)->toDateString();

            $job = JobPosting::firstOrCreate(['slug' => $slug], [
                'user_id' => $pemberi->id,
                'category_id' => Category::where('slug', $kategori)->firstOrFail()->id,
                'region_id' => $this->wilayah($wilayah),
                'title' => $judul,
                'description' => $uraian,
                'worker_count' => $orang,
                'job_type' => $jenis,
                'work_date' => $tanggal,
                'start_time' => $mulai,
                'end_time' => $selesai,
                'wage' => $upah,
                'wage_unit' => $satuan,
                'payment_method' => 'tunai',
                'payment_time' => $satuan === 'per_bulan' ? 'bulanan' : 'setelah_pekerjaan',
                'location_detail' => 'Alamat contoh',
                'is_hidden' => false,
                'status' => 'active',
            ]);

            if (! $job->wasRecentlyCreated) {
                $job->update(['work_date' => $tanggal]);
            }

            $hasil[$slug] = $job;
        }

        return $hasil;
    }

    /** @param  array<string, JobPosting>  $lowongan */
    private function isiLamaran(User $pencari, array $lowongan): void
    {
        // Penerimaan hanya di lowongan yang butuh lebih dari satu orang, supaya lowongannya tetap terbuka.
        $data = [
            'demo-pembersih-penginapan' => ApplicationStatus::Accepted,
            'demo-bantu-masak' => ApplicationStatus::Seen,
            'demo-pemetik-kopi' => ApplicationStatus::Seen,
            'demo-penjaga-warung' => ApplicationStatus::Rejected,
            'demo-kurir-paket' => ApplicationStatus::Sent,
            'demo-toko-oleh-oleh' => ApplicationStatus::Sent,
        ];

        foreach ($data as $slug => $status) {
            $job = $lowongan[$slug];
            $lamaran = Application::firstOrNew([
                'job_id' => $job->id,
                'seeker_profile_id' => $pencari->seekerProfile()->value('id'),
            ]);

            // Lamaran yang sudah ada mungkin sudah diputuskan saat demo, jadi dibiarkan.
            if ($lamaran->exists) {
                continue;
            }

            $lamaran->forceFill(['status' => $status, 'created_at' => now()->subDays(2)])->save();

            $tahap = match ($status) {
                ApplicationStatus::Sent => [],
                ApplicationStatus::Seen => [ApplicationStatus::Seen],
                default => [ApplicationStatus::Seen, $status],
            };
            $dari = ApplicationStatus::Sent;
            foreach ($tahap as $urutan => $ke) {
                $lamaran->statusLogs()->make([
                    'from_status' => $dari,
                    'to_status' => $ke,
                    'changed_by' => $job->user_id,
                ])->forceFill(['created_at' => now()->subDay()->addHours($urutan)])->save();
                $dari = $ke;
            }
        }
    }

    /**
     * Laporan dan tiket yang menunggu diperiksa Admin.
     *
     * @param  array<string, JobPosting>  $lowongan
     */
    private function isiAntreanAdmin(User $pencari, User $pemberi, array $lowongan): void
    {
        foreach ([
            ['demo-angkut', ReportReason::MoneyRequest, 'Saya diminta membayar uang pendaftaran sebelum bekerja.'],
            ['demo-toko-pakaian', ReportReason::FalseData, 'Alamat tokonya tidak sesuai dengan yang ditulis di lowongan.'],
        ] as [$slug, $alasan, $uraian]) {
            $laporan = $lowongan[$slug]->reports()->firstOrCreate(['user_id' => $pencari->id], [
                'reason' => $alasan,
                'description' => $uraian,
                'priority' => ReportPriority::Normal,
                'status' => ReportStatus::Pending,
            ]);

            if ($laporan->wasRecentlyCreated) {
                AdminTaskQueue::push(AdminTaskType::Report, 'report', $laporan->id);
            }
        }

        foreach ([
            [$pencari, 'Cara mengubah pengalaman kerja', 'Saya salah menulis tahun di pengalaman kerja. Bagaimana cara memperbaikinya?'],
            [$pemberi, 'Lowongan untuk beberapa hari', 'Panen kopi saya berlangsung tiga hari. Apakah harus memasang tiga lowongan?'],
        ] as [$user, $judul, $pesan]) {
            $tiket = SupportTicket::firstOrCreate(['user_id' => $user->id, 'subject' => $judul], ['message' => $pesan]);

            if ($tiket->wasRecentlyCreated) {
                AdminTaskQueue::push(AdminTaskType::Ticket, 'support_ticket', $tiket->id);
            }
        }
    }

    private function wilayah(string $slug): int
    {
        return Region::where('slug', $slug)->firstOrFail()->id;
    }

    private function akun(string $email, string $nama, Role $peran, string $wa, string $sandi): User
    {
        $user = User::firstOrNew(['email' => $email]);
        $user->forceFill([
            'name' => $user->name ?? $nama,
            'password' => $sandi, // di-hash otomatis oleh cast
            'email_verified_at' => $user->email_verified_at ?? now(),
            'role' => $peran,
            'verification_status' => VerificationStatus::Verified,
            'whatsapp_number' => $user->whatsapp_number ?? $wa, // nomor yang sudah diganti tidak ditimpa
        ])->save();

        return $user;
    }
}
