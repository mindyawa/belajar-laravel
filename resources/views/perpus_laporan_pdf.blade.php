<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Koleksi Buku Perpustakaan Resmi</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 11px; color: #222; }
        .kop-surat { text-align: center; border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 16px; }
        .kop-surat h2 { margin: 0; font-size: 16px; text-transform: uppercase; color: #1a252f; }
        .kop-surat h4 { margin: 3px 0; font-size: 12px; font-weight: normal; color: #34495e; }
        .kop-surat p { margin: 2px 0; font-size: 9px; color: #555; }
        
        .meta-info { width: 100%; margin-bottom: 12px; font-size: 10px; }
        .meta-info td { padding: 3px 0; border: none; }
        
        .data-table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        .data-table th, .data-table td { border: 1px solid #333; padding: 6px 8px; text-align: left; }
        .data-table th { background-color: #2c3e50; color: #ffffff; text-align: center; font-size: 10px; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .total-row { background-color: #f2f2f2; font-weight: bold; }

        .ttd-table { width: 100%; margin-top: 35px; }
        .ttd-table td { border: none; text-align: center; width: 50%; vertical-align: top; font-size: 11px; }
        .ruang-ttd { height: 60px; }
    </style>
</head>
<body>
    <!-- KOP SURAT RESMI -->
    <div class="kop-surat">
        <h2>UPT Perpustakaan Universitas</h2>
        <h4>Laporan Rekapitulasi Koleksi & Ketersediaan Buku</h4>
        <p>Gedung Perpustakaan Pusat Lt. 1-3 | Website: perpustakaan.kampus.ac.id | Email: perpus@kampus.ac.id</p>
    </div>

    <!-- METADATA LAPORAN -->
    <table class="meta-info">
        <tr>
            <td style="width: 20%;"><b>Filter Status</b></td>
            <td style="width: 30%;">: {{ $status_aktif }}</td>
            <td style="width: 20%;"><b>Tanggal Cetak</b></td>
            <td style="width: 30%;">: {{ $tanggal_cetak }}</td>
        </tr>
        <tr>
            <td><b>Jumlah Koleksi</b></td>
            <td>: {{ $rekap['total_judul'] }} Judul Buku</td>
            <td><b>Status Dokumen</b></td>
            <td>: Dokumen Resmi Terverifikasi Sistem</td>
        </tr>
    </table>

    <!-- TABEL DATA UTAMA -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 6%;">No</th>
                <th style="width: 15%;">Kode Buku</th>
                <th style="width: 42%;">Judul Buku</th>
                <th style="width: 22%;">Penulis</th>
                <th style="width: 15%;">Stok (Eks)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($buku as $item)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item['kode_buku'] }}</td>
                <td>{{ $item['judul_buku'] }}</td>
                <td>{{ $item['penulis'] }}</td>
                <td class="text-center">{{ $item['stok'] }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td colspan="4" class="text-right">Total Eksemplar Stok Buku</td>
                <td class="text-center">{{ $rekap['total_stok'] }} Eksemplar</td>
            </tr>
            <tr class="total-row">
                <td colspan="4" class="text-right">Jumlah Judul Buku Tersedia</td>
                <td class="text-center">{{ $rekap['total_tersedia'] }} Judul</td>
            </tr>
            <tr class="total-row" style="background-color: #fcebe6;">
                <td colspan="4" class="text-right">Jumlah Judul Menipis / Habis</td>
                <td class="text-center">{{ $rekap['total_menipis'] + $rekap['total_habis'] }} Judul</td>
            </tr>
        </tbody>
    </table>

    <!-- LEMBAR PENGESAHAN TANDA TANGAN -->
    <table class="ttd-table">
        <tr>
            <td>
                Mengetahui,<br>
                <b>Kepala UPT Perpustakaan</b>
                <div class="ruang-ttd"></div>
                <u><b>( Dra. Hj. Ratna Sari, M.Lib. )</b></u><br>
                NIP. 19780512 200501 2 001
            </td>
            <td>
                Tangerang Selatan, {{ $tanggal_cetak }}<br>
                <b>Koordinator Pelayanan & Sirkulasi</b>
                <div class="ruang-ttd"></div>
                <u><b>( Septa, S.Kom., M.Kom. )</b></u><br>
                NIP. 19890918 201402 1 003
            </td>
        </tr>
    </table>
</body>
</html>
