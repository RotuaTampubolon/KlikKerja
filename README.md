# KlikKerja

Sistem informasi penyalur tenaga kerja informal. Proyek kelompok mata kuliah Pemrograman dan Pengujian Web, Institut Teknologi Del.

## Tim dan Modul
| Modul | Pemilik | Reviewer PR |
|---|---|---|
| 1 Akun, profil, halaman publik, notifikasi | Rotua | Olivia |
| 2 Verifikasi, laporan, admin | Ingrate | Rotua |
| 3 Lowongan | Doy | Ingrate |
| 4 Lamaran dan buka kontak | Olivia | Doy |

Papan tugas: https://trello.com/invite/b/6af961d2680fcaea4c10424c/ATTIe8d675c0cda668b8b77cc43a6cf20eecDA5AD76C/klikkerja

## Setup
1. git clone <url-repo> && cd klikkerja
2. composer install
3. cp .env.example .env
4. php artisan key:generate
5. Buat database kosong bernama klikkerja (MySQL 8)
6. Isi DB_USERNAME dan DB_PASSWORD di .env, lalu ubah OTP_DRIVER menjadi `tanpa`
7. php artisan migrate --seed
8. npm install
9. npm run build
10. php artisan serve, lalu buka http://localhost:8000

Opsional:
- Akun dan lowongan contoh untuk mencoba alur lamaran: php artisan db:seed --class=DemoSeeder
- Halaman Admin ada di /admin/masuk. Aktifkan 2FA dulu: php artisan admin:2fa email-admin
- Masuk dengan Google: isi GOOGLE_CLIENT_ID dan GOOGLE_CLIENT_SECRET.
- Email verifikasi dan lupa kata sandi: isi MAIL_*. Selama MAIL_MAILER=log, isi emailnya ada di storage/logs/laravel.log.

## REST API
Daftar rute, contoh, dan kode kesalahan ada di [docs/API.md](docs/API.md).

## Sumber Gambar
Ilustrasi kategori (`public/images/kategori`) dan animasi beranda (`public/images/beranda-animasi.svg`) dari [Storyset](https://storyset.com/work), gaya Cuate, Freepik License. Lisensi gratisnya mewajibkan sumber dicantumkan. Kredit belum ditampilkan di web.

## Data Wilayah
38 provinsi dan 514 kabupaten/kota, mengacu pada Kepmendagri Nomor 300.2.2-2138 Tahun 2025. Versi tabelnya dari [idn-area-data](https://github.com/fityannugroho/idn-area-data) (lisensi MIT, lihat `database/seeders/data/LICENSE-idn-area-data`).

`php artisan migrate --seed` sudah memasukkannya. Untuk database yang sudah berisi data, jalankan perintah ini; data lama tidak diubah:

    php artisan db:seed --class=IndonesiaRegionSeeder

## Aturan Git
- Branch main diproteksi. Tidak ada push langsung.
- Satu fitur satu branch: modul1/google-login, modul3/form-lowongan, dst.
- Semua perubahan lewat Pull Request dan wajib di-approve satu orang lain (lihat tabel reviewer).
- Pesan commit: feat(modul3): tambah filter kategori | fix(modul4): ... | test(modul2): ... | docs: ...
- Perubahan migrasi hanya lewat PR dan diumumkan di grup.

## Aturan Trello
- Satu kartu satu pemilik, wajib ada due date.
- Pindah list sesuai status, tulis satu kalimat setiap pindah.
- Macet lebih dari 2 hari: pindahkan ke Terhambat dan tulis alasannya.