<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>404 - E-Perpustakaan Kampus</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; text-align: center; padding-top: 80px; color: #333; }
        .error-card { max-width: 520px; margin: auto; background: white; padding: 35px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); border-top: 6px solid #8e44ad; }
        .ikon { font-size: 54px; }
        h1 { font-size: 60px; margin: 0; color: #8e44ad; }
        h3 { margin-top: 8px; color: #2c3e50; }
        p { color: #666; line-height: 1.6; }
        .pesan-khusus { background: #f4ecf7; color: #6c3483; padding: 12px; border-radius: 6px; font-weight: bold; margin: 15px 0; }
        .btn { display: inline-block; margin: 10px 5px 0; padding: 10px 18px; background: #2c3e50; color: white; text-decoration: none; border-radius: 6px; font-size: 14px; }
        .btn-ungu { background: #8e44ad; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="ikon">📚</div>
        <h1>404</h1>
        <h3>Buku atau Halaman Tidak Ditemukan</h3>

        @if ($exception->getMessage())
            <div class="pesan-khusus">
                Detail: {{ $exception->getMessage() }}
            </div>
        @else
            <p>Halaman yang kamu cari tidak ada di rak E-Perpustakaan Kampus.</p>
        @endif

        <a href="{{ url('/perpus/peminjaman') }}" class="btn btn-ungu">Ke Peminjaman Buku</a>
        <a href="{{ url('/perpus/katalog-api') }}" class="btn">Ke Katalog Buku</a>
    </div>
</body>
</html>