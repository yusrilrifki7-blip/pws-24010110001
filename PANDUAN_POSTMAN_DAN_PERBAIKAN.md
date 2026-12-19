# Panduan JWT (Pertemuan 11)

## Urutan menjalankan (sekali saja, dari terminal VSCode di folder webservice)
1. Nyalakan MySQL XAMPP (port 3307), pastikan database `webservice-laravel` ada.
2. `php -v`  -> harus PHP 8.4.1 atau lebih baru (syarat Laravel 13 di composer.lock).
3. `php artisan config:clear`
4. `php artisan migrate`
5. `php artisan db:seed --class=UserSeeder`   (sesuai modul; JALANKAN SEKALI SAJA. Kalau muncul Duplicate entry, akun sudah ada, lewati langkah ini)
   Data province/city/district: `php artisan db:seed` (aman diulang).
6. `php artisan serve`

Cek di MySQL: `SELECT email, role FROM users;` harus ada admin@example.com (admin) dan user@example.com (user).

## Postman
- Import file `Web_Service.postman_collection.json`. Header `Accept: application/json` dan Bearer `{{token}}` sudah terpasang.
- Jalankan request nomor 1 sampai 13 berurutan (klik kanan collection -> Run). 
- Nomor 4 dan 8 otomatis menyimpan token. Nomor 10 menyimpan token baru dan token lama ke `old_token`.
- Login hanya boleh 5 kali per menit; kalau muncul 429, tunggu 1 menit.

## Arti hasil
| Hasil | Artinya |
|---|---|
| 401 Unauthenticated. | Tidak ada token / token salah / sudah logout |
| 401 Invalid credentials. | Email atau password salah, ATAU user belum ada di tabel users (seeder belum jalan) |
| 403 This action is unauthorized. | Login sebagai user biasa, bukan admin |
| 429 Too Many Attempts. | Login lebih dari 5 kali per menit |


# Tugas 3: Uji di Postman

1. Isi ulang database: `php artisan migrate:fresh --seed` (jangan menjalankan seeder dua kali tanpa migrate:fresh).
2. `php artisan serve`, lalu import ulang `Web_Service.postman_collection.json`.
3. Jalankan folder **Tugas 3 (JWT + Hak Akses + Restore)** berurutan (klik kanan folder -> Run). Setiap request punya test otomatis yang mengecek status. Login dilakukan 3 kali (user, operator, admin), masih di bawah batas 5 per menit.

| No | Akun | Request | Diharapkan |
|---|---|---|---|
| 01 | tanpa token | GET /cities | 401 |
| 03 | user | GET /cities/1/districts | 200 |
| 04 | user | POST /cities | 403, data tidak bertambah |
| 06-07 | operator | POST /cities lalu DELETE | 201 lalu 204 |
| 08 | operator | POST /provinces | 403 |
| 09 | operator | POST /cities/{id}/restore | 403 |
| 11 | admin | POST /cities/{id}/restore | 200 |
| 12 | admin | restore yang sama lagi | 404 |
| 13-17 | admin | provinsi baru, kota, hapus kota, hapus provinsi, restore kota | 409 Province is deleted. |
| 18-24 | admin | district: hapus kota induk, restore district | 409 City is deleted., lalu 200 dan 404 |

Cek di phpMyAdmin: `deleted_at` kota yang dipulihkan kembali NULL, dan kota yang ditolak 409 masih terisi.