<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pinjam Buku</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 40px;">
    <h1>Halaman Peminjaman Buku</h1>
    <p>Halo {{ Auth::user()->name }}! Silakan pilih buku yang ingin kamu pinjam.</p>
    <a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a>
</body>
</html>