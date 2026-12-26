# REST API KlikKerja (v1)

Alamat dasar lokal: `http://127.0.0.1:8000/api/v1`

- Data dikirim dan diterima dalam format JSON. Sertakan header `Accept: application/json`.
- Rute bertanda **token** membutuhkan header `Authorization: Bearer <token>`. Token didapat dari `POST /login` dan berlaku 30 hari.
- Batas pemakaian: 60 permintaan per menit, khusus login 5 per menit.

## Daftar rute

| Metode | Alamat | Kegunaan | Akses | Berhasil |
|---|---|---|---|---|
| POST | `/login` | Masuk dan mendapat token | Publik | 200 |
| GET | `/me` | Data akun sendiri | token | 200 |
| POST | `/logout` | Menghapus token yang dipakai | token | 204 |
| GET | `/categories` | Daftar kategori | Publik | 200 |
| GET | `/regions` | Daftar provinsi | Publik | 200 |
| GET | `/regions/{id}` | Wilayah di bawah `{id}` | Publik | 200 |
| GET | `/jobs` | Daftar lowongan aktif | Publik | 200 |
| GET | `/jobs/{slug}` | Detail lowongan | Publik | 200 |
| GET | `/my/jobs` | Lowongan milik sendiri | token, Pemberi Kerja | 200 |
| POST | `/my/jobs` | Membuat lowongan | token, Pemberi Kerja | 201 |
| PUT | `/my/jobs/{id}` | Mengubah lowongan | token, pemilik | 200 |
| DELETE | `/my/jobs/{id}` | Menghapus lowongan | token, pemilik | 204 |
| POST | `/jobs/{slug}/applications` | Melamar | token, Pencari Kerja | 201 |
| GET | `/applications` | Lamaran milik sendiri | token, Pencari Kerja | 200 |
| GET | `/applications/{id}` | Detail satu lamaran | token, Pencari Kerja | 200 |

Pemberi Kerja dan Pencari Kerja harus sudah lolos verifikasi identitas.

## Mencari lowongan

`GET /jobs?q=kebun&category=1&region=2&job_type=harian&page=1`

Semua parameter boleh dikosongkan. Hasil dibagi 12 per halaman; keterangan halaman ada di `meta` dan `links`.

## Isian lowongan

Dipakai oleh `POST /my/jobs` dan `PUT /my/jobs/{id}`. PUT mengganti seluruh isi, jadi semua kolom wajib dikirim.

| Kolom | Isi |
|---|---|
| `title`, `description`, `location_detail` | Teks, wajib |
| `requirements` | Teks, boleh kosong |
| `category_id`, `region_id` | ID dari `/categories` dan `/regions` |
| `worker_count` | Angka, minimal 1 |
| `job_type` | `harian`, `paruh_waktu`, `penuh_waktu`, `kontrak` |
| `work_date` | `YYYY-MM-DD`, tidak boleh sebelum hari ini |
| `start_time`, `end_time` | `HH:MM`, jam selesai setelah jam mulai |
| `wage` | Angka, minimal 1 |
| `wage_unit` | `per_jam`, `per_hari`, `per_pekerjaan`, `per_bulan` |
| `payment_method` | `tunai`, `transfer` |
| `payment_time` | `setelah_pekerjaan`, `harian`, `mingguan`, `bulanan` |

Aturan tambahan:

- Kategori dan upah tidak bisa diubah setelah ada pelamar (422).
- Lowongan yang sudah memiliki pelamar, laporan, atau riwayat moderasi tidak bisa dihapus (409).
- `location_detail`, `status`, dan `is_hidden` hanya tampil untuk pemilik lowongan.

## Kode kesalahan

| Kode | Arti |
|---|---|
| 401 | Token tidak ada atau salah, atau kata sandi salah |
| 403 | Tidak berhak: peran salah, belum terverifikasi, akun diblokir, atau bukan pemilik |
| 404 | Data tidak ditemukan |
| 409 | Bentrok: sudah pernah melamar, atau lowongan tidak bisa dihapus |
| 422 | Isian salah; rinciannya ada di `errors` |
| 429 | Terlalu banyak permintaan |

```json
{
  "message": "Upah tidak dapat diubah karena lowongan sudah memiliki pelamar.",
  "errors": { "wage": ["Upah tidak dapat diubah karena lowongan sudah memiliki pelamar."] }
}
```

Saat `APP_DEBUG=true` (komputer lokal), jawaban kesalahan juga memuat rincian teknis seperti `exception` dan `trace`. Di server asli `APP_DEBUG` wajib `false`.

## Contoh dengan akun demo

Siapkan akun demo lokal dengan `php artisan db:seed --class=DemoSeeder`. Emailnya `pencari@klikkerja.test` dan `pemberi@klikkerja.test`; kata sandinya tertulis di `database/seeders/DemoSeeder.php`.

```bash
# 1. Masuk, lalu salin nilai "token"
curl -X POST http://127.0.0.1:8000/api/v1/login \
  -H "Accept: application/json" \
  -d "email=pencari@klikkerja.test" -d "password=<kata sandi demo>"

# 2. Melamar
curl -X POST http://127.0.0.1:8000/api/v1/jobs/demo-tukang-cat/applications \
  -H "Accept: application/json" -H "Authorization: Bearer <token>"
```

## Pengujian

```bash
php artisan test tests/Feature/Api
```
