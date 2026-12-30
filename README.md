# KlikKerja

![PHP 8.4](https://img.shields.io/badge/PHP-8.4-777BB4?logo=php&logoColor=white)
![Laravel 13](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![Tailwind CSS 4](https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white)
![MySQL 8](https://img.shields.io/badge/MySQL-8-4479A1?logo=mysql&logoColor=white)

KlikKerja mempertemukan pencari kerja harian dengan pemberi kerja. Setiap lowongan mencantumkan upah, jadwal, dan wilayah. Identitas pengguna diperiksa Admin, dan kontak baru terbuka setelah lamaran diterima.

Proyek mata kuliah Pemrograman dan Pengujian Aplikasi Web (12S3101), Institut Teknologi Del.

## Fitur

| Peran | Kemampuan |
|---|---|
| Pencari Kerja | Mencari lowongan, melamar, memantau status lamaran, dan melaporkan lowongan |
| Pemberi Kerja | Memasang dan mengelola lowongan, serta menerima atau menolak pelamar |
| Admin | Memeriksa identitas, menangani laporan dan tiket, memoderasi lowongan, dan memberi sanksi |

## Alur

```mermaid
flowchart LR
    A[Daftar] --> B[Verifikasi identitas]
    B --> C[Pasang lowongan]
    B --> D[Lamar pekerjaan]
    C --> D
    D --> E[Lamaran diterima]
    E --> F[Kontak terbuka]
```

## Pemasangan

Membutuhkan PHP 8.4, Composer, MySQL 8, dan Node.js 22.12 atau lebih baru.

```bash
git clone https://github.com/RotuaTampubolon/KlikKerja.git
cd KlikKerja
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Buat database `klikkerja`, isi `DB_USERNAME` dan `DB_PASSWORD` di `.env`, lalu jalankan:

```bash
php artisan migrate --seed
php artisan db:seed --class=DemoSeeder   # akun dan lowongan contoh
npm run build
php artisan serve
```

Web terbuka di <http://localhost:8000>, dan halaman Admin di `/admin/masuk`. Akun contohnya tercantum di `database/seeders`. Google, email, dan server publik diatur lewat `.env`.

## Pengujian

```bash
php artisan test
```

Lebih dari 500 tes otomatis mencakup alur tiap peran, hak akses, validasi, dan REST API.

## REST API

API tersedia di `/api/v1` dengan autentikasi token. Dokumentasi lengkap: [docs/API.md](docs/API.md).

## Keamanan

- Foto identitas disimpan secara privat dan hanya dapat dibuka Admin.
- Admin masuk dengan autentikasi dua langkah.
- Akses diperiksa menurut peran, status verifikasi, dan kepemilikan data.
- Percobaan masuk dibatasi, dan tindakan penting Admin dicatat.

## Tim

| Modul | Penanggung jawab |
|---|---|
| Akun, profil, halaman publik, dan notifikasi | Rotua |
| Verifikasi, laporan, dan Admin | Ingrate |
| Lowongan | Doy |
| Lamaran dan kontak | Olivia |

## Sumber

Data wilayah dari [idn-area-data](https://github.com/fityannugroho/idn-area-data) (MIT). Ilustrasi dari [Storyset](https://storyset.com/work).
