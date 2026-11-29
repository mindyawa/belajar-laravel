<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Buku</title>
</head>
<body style="font-family: Arial, sans-serif; padding: 40px;">
    <h1>Halaman Kelola Koleksi Buku</h1>
    <p>Halo Pustakawan {{ Auth::user()->name }}! Di sini kamu bisa menambah, mengubah, dan menghapus data buku.</p>
    <a href="{{ url('/perpus/dashboard') }}">&laquo; Kembali ke Dashboard</a>
</body>
</html>