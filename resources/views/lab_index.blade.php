<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $judul_halaman }}</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; margin: 0; padding: 30px; color: #333; }
        .container { max-width: 1000px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; margin-top: 0; border-bottom: 3px solid #ff2d20; padding-bottom: 10px; }
        .nav { margin-bottom: 20px; }
        .nav a { display: inline-block; padding: 8px 16px; margin-right: 6px; text-decoration: none; border-radius: 5px; background: #ecf0f1; color: #2c3e50; }
        .nav a.aktif { background: #2c3e50; color: white; }
        .info-box { background: #eef6ff; border-left: 4px solid #3498db; padding: 12px 15px; margin-bottom: 20px; border-radius: 4px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        th { background-color: #2c3e50; color: white; }
        tr:hover { background-color: #f9f9f9; }
        .badge { padding: 5px 10px; border-radius: 12px; font-size: 12px; font-weight: bold; color: white; }
        .badge-hijau { background-color: #27ae60; }
        .badge-merah { background-color: #e74c3c; }
        .btn-detail { background-color: #3498db; color: white; padding: 6px 12px; text-decoration: none; border-radius: 5px; font-size: 13px; }
        .btn-detail:hover { background-color: #2980b9; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $judul_halaman }}</h1>

        <div class="nav">
            <a href="{{ url('/laboratorium') }}" class="{{ $filter_aktif === 'Semua' ? 'aktif' : '' }}">Semua Lab</a>
            <a href="{{ url('/laboratorium/status/Tersedia') }}" class="{{ $filter_aktif === 'Tersedia' ? 'aktif' : '' }}">Tersedia</a>
            <a href="{{ url('/laboratorium/status/Maintenance') }}" class="{{ $filter_aktif === 'Maintenance' ? 'aktif' : '' }}">Maintenance</a>
        </div>

        <div class="info-box">
            Menampilkan <b>{{ count($data_lab) }} Laboratorium</b> dengan total <b>{{ $total_pc }} unit PC</b>.
        </div>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Lab</th>
                    <th>Penanggung Jawab</th>
                    <th>Kapasitas</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_lab as $lab)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><b>{{ $lab['kode_lab'] }}</b></td>
                    <td>{{ $lab['nama_lab'] }}</td>
                    <td>{{ $lab['penanggung_jawab'] }}</td>
                    <td>{{ $lab['kapasitas_pc'] }} PC</td>
                    <td>
                        @if ($lab['status'] === 'Tersedia')
                            <span class="badge badge-hijau">Tersedia</span>
                        @else
                            <span class="badge badge-merah">{{ $lab['status'] }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ url('/laboratorium/detail/' . $lab['kode_lab']) }}" class="btn-detail">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>