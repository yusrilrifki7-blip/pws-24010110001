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
