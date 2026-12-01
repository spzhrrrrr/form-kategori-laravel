# Form Kategori Produk — Laravel + MySQL

Tugas Session 8 (Form Processing, Validation & CRUD).
Form untuk menyimpan data **Kategori produk** e-commerce ke database MySQL.

## Isi repo
- **`file-utama/`** — 5 file inti buatan sendiri.
- **`bukti/`** — screenshot bukti data berhasil tersimpan di database (phpMyAdmin).

## File utama & lokasi aslinya di projek Laravel
| File di `file-utama/` | Lokasi asli di projek Laravel | Fungsi |
|---|---|---|
| `web.php` | `routes/web.php` | Rute `/kategori` (GET form, POST simpan) |
| `KategoriController.php` | `app/Http/Controllers/` | Logika tampil + simpan + validasi |
| `Kategori.php` | `app/Models/` | Model Eloquent tabel `kategoris` |
| `2026_12_01_000000_create_kategoris_table.php` | `database/migrations/` | Struktur tabel `kategoris` (nama, deskripsi) |
| `create.blade.php` | `resources/views/kategori/` | Tampilan form |

## Cara pakai (di projek Laravel baru)
1. `composer create-project laravel/laravel ecommerce-kategori`
2. Salin tiap file di `file-utama/` ke lokasi aslinya (tabel di atas).
3. Buat database `ecommerce_kategori` di phpMyAdmin, set `.env`:
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=ecommerce_kategori
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. `php artisan migrate`
5. `php artisan serve` lalu buka `http://127.0.0.1:8000/kategori`
