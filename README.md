Tugas 1 & 2

## Identitas

| Keterangan | Isi |
|---|---|
| Nama | M. Alfian Ramdhani |
| NIM | 24010110025 |
| Kelas | A1 — S1 Ilmu Komputer |

## Perhitungan Nomor Provinsi

Rumus dari soal: **nomor provinsi = (dua digit terakhir NIM mod 38) + 1**

```
NIM             = 24010110025
dua digit akhir = 25
25 mod 38       = 25
25 + 1          = 26
```

Nomor **26** adalah **Sulawesi Tengah** dengan kode wilayah Kemendagri **72**.

Data seeder City dan District diambil dari kode wilayah Kemendagri provinsi 72
(Kota Palu 72.71, Kabupaten Donggala 72.03, Kabupaten Sigi 72.10, Kabupaten Banggai 72.01).

## Struktur Data

```
provinces (1) ──< cities (N) ──< districts (N)
```

| Tabel | Kolom |
|---|---|
| `provinces` | id, code (10, unique), name (50), timestamps, deleted_at |
| `cities` | id, province_id (FK), code (10, unique), name (100), timestamps, deleted_at |
| `districts` | id, city_id (FK), code (10, unique), name (100), timestamps, deleted_at |

Semua model memakai `#[Fillable]` dan `SoftDeletes`.

## Cara Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed --force
php artisan serve
```

Server berjalan di `http://127.0.0.1:8000`. Semua request API wajib mengirim header
`Accept: application/json`.

`.env.example` memakai driver `mysql` (cocok untuk MariaDB XAMPP maupun MySQL 8) dengan nama
database `webservice-laravel`. Opsi `--force` pada `migrate` wajib disertakan agar database yang
belum ada langsung dibuat tanpa pertanyaan `Would you like to create it?` — tanpa `--force`,
perintah itu berhenti dengan `SQLSTATE[HY000] [1049] Unknown database`. Pastikan MySQL/MariaDB
XAMPP sudah menyala sebelum menjalankan perintah ini.

## Daftar Endpoint

### Province

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/provinces` | Daftar provinsi, 10 per halaman |
| GET | `/api/provinces/{province}` | Detail provinsi |
| POST | `/api/provinces` | Tambah provinsi (201) |
| PUT / PATCH | `/api/provinces/{province}` | Ubah provinsi |
| DELETE | `/api/provinces/{province}` | Hapus provinsi (204), 409 jika masih punya city |

### City

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/cities` | Daftar kota/kabupaten, paginasi 10, urut `code` |
| GET | `/api/provinces/{province}/cities` | Daftar kota dalam satu provinsi |
| GET | `/api/cities/{city}` | Detail kota beserta `province` |
| POST | `/api/cities` | Tambah kota (201) |
| PUT / PATCH | `/api/cities/{city}` | PUT wajib lengkap, PATCH boleh sebagian |
| DELETE | `/api/cities/{city}` | Hapus kota (204), 409 jika masih punya district |

### District

| Method | URL | Keterangan |
|---|---|---|
| GET | `/api/districts` | Daftar kecamatan, paginasi 10, urut `code` |
| GET | `/api/cities/{city}/districts` | Daftar kecamatan dalam satu kota |
| GET | `/api/districts/{district}` | Detail kecamatan beserta `city` |
| POST | `/api/districts` | Tambah kecamatan (201) |
| PUT / PATCH | `/api/districts/{district}` | PUT wajib lengkap, PATCH boleh sebagian |
| DELETE | `/api/districts/{district}` | Hapus kecamatan (204, soft delete) |

### Contoh Respons

```json
GET /api/cities/4  →  200

{
  "data": {
    "id": 4,
    "province_id": 3,
    "code": "72.71",
    "name": "Kota Palu",
    "province": { "id": 3, "code": "SULTENG", "name": "Sulawesi Tengah" },
    "created_at": "2026-12-09T03:52:32.000000Z",
    "updated_at": "2026-12-09T03:52:32.000000Z"
  }
}
```

## Aturan Validasi

| Field | Aturan |
|---|---|
| `province_id` | wajib, integer, ada di tabel `provinces` dan belum dihapus |
| `city_id` | wajib, integer, ada di tabel `cities` dan belum dihapus |
| `code` | wajib, string, maks 10, unik (kode milik sendiri boleh dikirim ulang) |
| `name` | wajib, string, maks 100 |

Pelanggaran validasi dibalas **422**. ID yang tidak ada dibalas **404** dengan
`{"message":"Data not found."}`, URL yang salah dibalas `{"message":"Endpoint not found."}`.

## Data Seeder

- `ProvinceSeeder` — NTB, NTT, dan SULTENG (provinsi sesuai NIM)
- `CitySeeder` — 4 kota/kabupaten di Sulawesi Tengah: Banggai (72.01), Donggala (72.03),
  Sigi (72.10), Kota Palu (72.71)
- `DistrictSeeder` — 3 kecamatan untuk setiap kota (total 12)
