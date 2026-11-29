<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Simulasi Peminjaman Buku - E-Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 40px; }
        .card { max-width: 900px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 3px solid #8e44ad; padding-bottom: 10px; }
        .nav a { display: inline-block; margin-right: 8px; padding: 7px 14px; background: #ecf0f1; color: #2c3e50; text-decoration: none; border-radius: 5px; font-size: 14px; }
        .nav a.debug { background: #8e44ad; color: white; }
        .alert-sukses { background: #d4edda; color: #155724; border-left: 5px solid #28a745; padding: 12px 15px; border-radius: 5px; margin-top: 15px; }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 5px solid #dc3545; padding: 12px 15px; border-radius: 5px; margin-top: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #2c3e50; color: white; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #eee; }
        .badge-habis { background: #e74c3c; color: white; padding: 3px 8px; border-radius: 10px; font-size: 12px; }
        input[type=number] { width: 70px; padding: 6px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-pinjam { background: #27ae60; color: white; border: none; padding: 7px 12px; border-radius: 4px; cursor: pointer; font-weight: bold; }
        .btn-404 { background: #e67e22; color: white; border: none; padding: 7px 12px; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Simulasi Peminjaman Buku</h2>

        <div class="nav">
            <a href="{{ url('/perpus/katalog-api') }}">+ Tambah Buku (Katalog API)</a>
            <a href="{{ url('/perpus/peminjaman?debug=1') }}" class="debug">Debug dd()</a>
        </div>

        @if (session('sukses'))
            <div class="alert-sukses">✓ {{ session('sukses') }}</div>
        @endif

        @if (session('error'))
            <div class="alert-error">
                <b>Peringatan Sistem (Tertangkap Blok Try-Catch):</b><br>
                {{ session('error') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Pinjam</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $buku)
                <tr>
                    <td><b>{{ $buku->kode_buku }}</b></td>
                    <td>{{ $buku->judul_buku }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>
                        @if ($buku->stok <= 0)
                            <span class="badge-habis">Habis</span>
                        @else
                            {{ $buku->stok }}
                        @endif
                    </td>
                    <td>
                        <form method="POST" action="{{ url('/perpus/peminjaman/' . $buku->id) }}">
                            @csrf
                            <input type="number" name="jumlah" value="1">
                            <button type="submit" class="btn-pinjam">Pinjam</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5">Belum ada buku. Tambahkan dulu lewat halaman Katalog API.</td></tr>
                @endforelse
            </tbody>
        </table>

        <form method="POST" action="{{ url('/perpus/peminjaman/99999') }}" style="margin-top: 20px;">
            @csrf
            <input type="hidden" name="jumlah" value="1">
            <b>Uji Error 404:</b>
            <button type="submit" class="btn-404">Pinjam buku dengan ID 99999 (tidak terdaftar)</button>
        </form>
    </div>
</body>
</html>