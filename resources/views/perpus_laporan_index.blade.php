<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Koleksi Buku - E-Perpustakaan</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f4f6f9; padding: 30px; color: #333; margin: 0; }
        .container { max-width: 980px; margin: auto; background: white; padding: 28px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.08); }
        .header-title { display: flex; align-items: center; justify-content: space-between; border-bottom: 3px solid #8e44ad; padding-bottom: 12px; margin-bottom: 20px; }
        h2 { margin: 0; color: #2c3e50; }
        .nav-link { color: #8e44ad; text-decoration: none; font-size: 13px; font-weight: bold; }
        .nav-link:hover { text-decoration: underline; }

        .toolbar { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; background: #fdfaf6; padding: 15px 18px; border-radius: 8px; border: 1px solid #fae8d8; margin-bottom: 22px; }
        .filter-form { display: flex; align-items: center; gap: 10px; }
        select { padding: 8px 12px; border-radius: 5px; border: 1px solid #ccc; font-size: 13px; background: white; }
        
        .btn { padding: 8px 14px; border-radius: 5px; text-decoration: none; color: white; font-size: 13px; font-weight: bold; border: none; cursor: pointer; display: inline-block; transition: 0.2s; }
        .btn-filter { background: #8e44ad; }
        .btn-filter:hover { background: #732d91; }
        .btn-pdf { background: #e74c3c; }
        .btn-pdf:hover { background: #c0392b; }
        .btn-preview { background: #e67e22; }
        .btn-preview:hover { background: #d35400; }
        .btn-excel { background: #27ae60; }
        .btn-excel:hover { background: #219150; }
        .btn-print { background: #2980b9; }
        .btn-print:hover { background: #1f618d; }

        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 11px 12px; border: 1px solid #e1e8ed; text-align: left; }
        th { background: #2c3e50; color: white; font-size: 13px; }
        tr:hover { background-color: #fbfbfb; }
        .text-center { text-align: center; }

        .badge { padding: 4px 10px; border-radius: 12px; font-size: 11px; font-weight: bold; color: white; display: inline-block; }
        .badge-tersedia { background-color: #27ae60; }
        .badge-menipis { background-color: #e67e22; }
        .badge-habis { background-color: #c0392b; }

        .rekap-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; margin-top: 25px; }
        .rekap-card { background: #f8f9fa; border: 1px solid #e9ecef; border-left: 4px solid #8e44ad; padding: 12px 16px; border-radius: 6px; }
        .rekap-card span { font-size: 12px; color: #666; display: block; }
        .rekap-card b { font-size: 18px; color: #2c3e50; }

        /* Aturan Cetak Langsung (Browser Print) */
        @media print {
            .no-print { display: none !important; }
            body { background: white; padding: 0; }
            .container { box-shadow: none; max-width: 100%; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header-title">
            <div>
                <h2>Laporan Inventaris Koleksi Buku E-Perpustakaan</h2>
                <small style="color: #666;">Filter Aktif: <b>{{ $status_aktif }}</b></small>
            </div>
            <a href="{{ url('/perpus/peminjaman') }}" class="nav-link no-print">&larr; Kembali ke Peminjaman</a>
        </div>

        <!-- Toolbar Filter & Tombol Ekspor -->
        <div class="toolbar no-print">
            <form method="GET" action="{{ url('/perpus/laporan') }}" class="filter-form">
                <label><b>Status Stok:</b></label>
                <select name="status">
                    <option value="Semua" {{ $status_aktif == 'Semua' ? 'selected' : '' }}>Semua Buku</option>
                    <option value="Tersedia" {{ $status_aktif == 'Tersedia' ? 'selected' : '' }}>Tersedia (&ge; 5)</option>
                    <option value="Menipis" {{ $status_aktif == 'Menipis' ? 'selected' : '' }}>Stok Menipis (1-4)</option>
                    <option value="Habis" {{ $status_aktif == 'Habis' ? 'selected' : '' }}>Stok Habis (0)</option>
                </select>
                <button type="submit" class="btn btn-filter">Filter</button>
            </form>

            <div>
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=stream') }}" target="_blank" class="btn btn-preview">Preview PDF</a>
                <a href="{{ url('/perpus/laporan/pdf?status=' . $status_aktif . '&mode=download') }}" class="btn btn-pdf">Download PDF</a>
                <a href="{{ url('/perpus/laporan/excel?status=' . $status_aktif) }}" class="btn btn-excel">Export Excel (CSV)</a>
                <button onclick="window.print()" class="btn btn-print">Cetak Langsung</button>
            </div>
        </div>

        <!-- Tabel Koleksi Buku -->
        <table>
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 15%;">Kode Buku</th>
                    <th style="width: 40%;">Judul Buku</th>
                    <th style="width: 20%;">Penulis</th>
                    <th style="width: 10%;" class="text-center">Stok</th>
                    <th style="width: 10%;" class="text-center">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($buku as $item)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><b>{{ $item['kode_buku'] }}</b></td>
                    <td>{{ $item['judul_buku'] }}</td>
                    <td>{{ $item['penulis'] }}</td>
                    <td class="text-center"><b>{{ $item['stok'] }}</b></td>
                    <td class="text-center">
                        @if ($item['status_stok'] === 'Tersedia')
                            <span class="badge badge-tersedia">Tersedia</span>
                        @elseif ($item['status_stok'] === 'Menipis')
                            <span class="badge badge-menipis">Menipis</span>
                        @else
                            <span class="badge badge-habis">Habis</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center" style="padding: 20px; color: #888;">
                        Tidak ada data buku yang sesuai dengan filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Ringkasan Rekapitulasi -->
        <div class="rekap-grid">
            <div class="rekap-card">
                <span>Total Judul Buku</span>
                <b>{{ $rekap['total_judul'] }} Judul</b>
            </div>
            <div class="rekap-card">
                <span>Total Eksemplar Stok</span>
                <b>{{ $rekap['total_stok'] }} Buku</b>
            </div>
            <div class="rekap-card">
                <span>Koleksi Tersedia</span>
                <b style="color: #27ae60;">{{ $rekap['total_tersedia'] }} Judul</b>
            </div>
            <div class="rekap-card">
                <span>Stok Menipis / Habis</span>
                <b style="color: #c0392b;">{{ $rekap['total_menipis'] + $rekap['total_habis'] }} Judul</b>
            </div>
        </div>
    </div>
</body>
</html>
