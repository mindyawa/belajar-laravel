# Portal Akademik & E-Perpustakaan (Belajar Laravel)

Aplikasi web berbasis **Laravel 12** dan **MySQL** yang dibangun bertahap sebagai praktik mata kuliah Pemrograman Web, Universitas Pamulang.

## Identitas Pembuat
- **Nama**: Meta Windiyawati
- **NIM**: 231011403541
- **Kelas / Program Studi**: 07TPLP013 / Teknik Informatika

## Fitur per Pertemuan
| Pertemuan | Fitur |
|---|---|
| 13 | Katalog Mata Kuliah & Direktori Laboratorium (routing, controller, view) |
| 14 | Registrasi, login, dan otorisasi role (Portal Akademik & E-Perpustakaan) |
| 15 | RESTful API data mahasiswa & katalog buku |
| 16 | Penanganan error, halaman 404, debugging, dan pengujian otomatis |
| 17 | Laporan dengan filter, cetak, export PDF (DomPDF) & Excel (CSV) |
| 18 | Halaman Pusat Kontak & pengelolaan proyek dengan Git dan GitHub |

## Kebutuhan Sistem
- PHP 8.2 atau lebih baru
- Composer
- MySQL (XAMPP / Laragon)

## Cara Menjalankan Proyek
1. Clone repositori:
   ```
   git clone https://github.com/mindyawa/belajar-laravel.git
   cd belajar-laravel
   ```
2. Install dependensi:
   ```
   composer install
   ```
3. Salin file konfigurasi dan buat kunci aplikasi:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database `belajar_laravel` di phpMyAdmin, lalu atur `.env`:
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=belajar_laravel
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan migrasi tabel:
   ```
   php artisan migrate
   ```
6. Jalankan server:
   ```
   php artisan serve
   ```
7. Buka `http://127.0.0.1:8000` di browser.

## Menjalankan Pengujian
```
php artisan test
```