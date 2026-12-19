# REST API Wilayah (Tugas 1 & 2 Pemrograman Web Service)

- Nama: YUSRIL RIFKI MUZAKKI
- NIM: 24010110001

## Perhitungan nomor provinsi

Nomor = (dua digit terakhir NIM mod 38) + 1 = (01 mod 38) + 1 = 2, yaitu **Sumatera Utara** (kode Kemendagri 12).

## Endpoint City

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kota (10 per halaman, urut kode) |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi |
| GET | /api/cities/{city} | Detail kota beserta provinsi |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/{city} | Ubah kota |
| DELETE | /api/cities/{city} | Hapus kota (409 jika masih punya kecamatan) |

## Endpoint District

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan (10 per halaman, urut kode) |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota |
| GET | /api/districts/{district} | Detail kecamatan beserta kota |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/{district} | Ubah kecamatan |
| DELETE | /api/districts/{district} | Hapus kecamatan |

## Menjalankan

```
composer install
cp .env.example .env
php artisan key:generate
# atur koneksi MySQL di .env (database: webservice-laravel)
php artisan migrate --seed
php artisan serve
```


---

# Tugas 3: JWT dan Hak Akses

Semua endpoint City dan District kini memakai `auth:api` (JWT) dan Gate lewat middleware `can:` di `routes/api.php`.

## Akun uji

| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

## Tabel hak akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | ✓ |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | ✓ | ✓ |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | ✓ |

Gate: `manage-provinces` (admin), `manage-regions` (admin dan operator), `restore-regions` (admin).

## Restore

| Method | URL | Keterangan |
|---|---|---|
| POST | /api/cities/{id}/restore | Pulihkan kota (admin), tanpa body |
| POST | /api/districts/{id}/restore | Pulihkan kecamatan (admin), tanpa body |

Berhasil, `POST /api/cities/6/restore` dengan token admin (200):

```json
{
  "data": {
    "id": 6,
    "province_id": 1,
    "code": "99.99",
    "name": "Kota Uji",
    "created_at": "...",
    "updated_at": "..."
  }
}
```

Ditolak karena provinsinya terhapus (409):

```json
{ "message": "Province is deleted." }
```

Catatan: ganti nilai `...` dan `id` dengan hasil asli dari komputer Anda sebelum dikumpulkan.

Aturan lain: ID tidak ada atau data tidak sedang terhapus -> 404 `Data not found.`; district yang kotanya terhapus -> 409 `City is deleted.`.

## Menjalankan setelah clone

```
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
```