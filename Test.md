13 Latihan: Katalog Mata Kuliah
Daftar mata kuliah: http://127.0.0.1:8000/matakuliah
Detail mata kuliah: http://127.0.0.1:8000/matakuliah/IF305
Uji 404: http://127.0.0.1:8000/matakuliah/IF999

13 Tugas: Direktori Laboratorium
Semua lab: http://127.0.0.1:8000/laboratorium
Filter Tersedia: http://127.0.0.1:8000/laboratorium/status/Tersedia
Filter Maintenance: http://127.0.0.1:8000/laboratorium/status/Maintenance
Detail lab: http://127.0.0.1:8000/laboratorium/detail/LAB01
Uji 404: http://127.0.0.1:8000/laboratorium/detail/LAB99

14 Latihan: Portal Akademik
Registrasi: http://127.0.0.1:8000/register
Login: http://127.0.0.1:8000/login
Dashboard (wajib login): http://127.0.0.1:8000/dashboard
Khusus admin: http://127.0.0.1:8000/panel-admin
Khusus mahasiswa: http://127.0.0.1:8000/krs-mahasiswa

14 Tugas: E-Perpustakaan
Registrasi: http://127.0.0.1:8000/perpus/register
Login: http://127.0.0.1:8000/perpus/login
Dashboard (wajib login): http://127.0.0.1:8000/perpus/dashboard
Khusus pustakawan: http://127.0.0.1:8000/perpus/kelola-buku
Khusus anggota: http://127.0.0.1:8000/perpus/pinjam-buku

15 Latihan: API Data Mahasiswa
Halaman client (Fetch API): http://127.0.0.1:8000/client-mahasiswa
JSON semua mahasiswa: http://127.0.0.1:8000/api/mahasiswa
JSON detail mahasiswa: http://127.0.0.1:8000/api/mahasiswa/1
JSON ID tidak ada (404): http://127.0.0.1:8000/api/mahasiswa/999

15 Tugas: API Katalog Buku
Halaman client (Fetch API): http://127.0.0.1:8000/perpus/katalog-api
JSON semua buku (200): http://127.0.0.1:8000/api/buku
JSON detail buku (200): http://127.0.0.1:8000/api/buku/1
JSON buku tidak ada (404): http://127.0.0.1:8000/api/buku/999

16 Latihan: Kalkulator IP Mahasiswa
Panel uji: http://127.0.0.1:8000/uji-nilai
Hitung IP normal: http://127.0.0.1:8000/uji-nilai/hitung/2410114001
Error try-catch (SKS 0): http://127.0.0.1:8000/uji-nilai/hitung/2410114003
Debug dd(): http://127.0.0.1:8000/uji-nilai/hitung/2410114001?debug=1
Uji 404: http://127.0.0.1:8000/uji-nilai/hitung/99999999
Test otomatis (terminal): php artisan test --filter NilaiAkademikTest

16 Tugas: QA Peminjaman Buku
Halaman peminjaman: http://127.0.0.1:8000/perpus/peminjaman
Debug dd(): http://127.0.0.1:8000/perpus/peminjaman?debug=1
404 URL palsu: http://127.0.0.1:8000/perpus/halaman-yang-tidak-ada
404 buku tidak ada: lewat tombol Uji Error 404 di halaman peminjaman
Log error: buka file storage/logs/laravel.log
Test otomatis (terminal): php artisan test

17 Latihan: Modul Laporan Kas Himpunan Mahasiswa
Halaman laporan web (Filter & Cetak): http://127.0.0.1:8000/laporan
Filter Pengeluaran: http://127.0.0.1:8000/laporan?kategori=Pengeluaran
Preview PDF (Stream): http://127.0.0.1:8000/laporan/pdf?kategori=Semua&mode=stream
Download PDF: http://127.0.0.1:8000/laporan/pdf?kategori=Semua&mode=download
Export Excel (CSV): http://127.0.0.1:8000/laporan/excel?kategori=Semua

17 Tugas: Modul Laporan Koleksi Buku E-Perpustakaan
Halaman laporan web (Filter & Cetak): http://127.0.0.1:8000/perpus/laporan
Filter Tersedia: http://127.0.0.1:8000/perpus/laporan?status=Tersedia
Filter Menipis: http://127.0.0.1:8000/perpus/laporan?status=Menipis
Filter Habis: http://127.0.0.1:8000/perpus/laporan?status=Habis
Preview PDF (Stream): http://127.0.0.1:8000/perpus/laporan/pdf?status=Semua&mode=stream
Download PDF: http://127.0.0.1:8000/perpus/laporan/pdf?status=Semua&mode=download
Export Excel (CSV): http://127.0.0.1:8000/perpus/laporan/excel?status=Semua
