# Form Kategori Produk — Laravel + MySQL

Tugas Session 8 (Form Processing, Validation & CRUD).
Form untuk menyimpan data **Kategori produk** e-commerce ke database MySQL.

## Isi repo

- **`file-utama/`** — 5 file inti
- **`bukti/`** — screenshot bukti data berhasil tersimpan di database (phpMyAdmin)

## File utama & lokasi aslinya di projek Laravel

| File di `file-utama/`                          | Lokasi asli di projek Laravel | Fungsi                                       |
| ---------------------------------------------- | ----------------------------- | -------------------------------------------- |
| `web.php`                                      | `routes/web.php`              | Rute `/kategori` (GET form, POST simpan)     |
| `KategoriController.php`                       | `app/Http/Controllers/`       | Logika tampil + simpan + validasi            |
| `Kategori.php`                                 | `app/Models/`                 | Model Eloquent tabel `kategoris`             |
| `2026_12_01_000000_create_kategoris_table.php` | `database/migrations/`        | Struktur tabel `kategoris` (nama, deskripsi) |
| `create.blade.php`                             | `resources/views/kategori/`   | Tampilan form                                |
